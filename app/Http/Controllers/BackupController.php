<?php

namespace App\Http\Controllers;

use App\Enums\BackupStatus;
use App\Enums\BackupType;
use App\Enums\Permission;
use App\Jobs\ProcessBackupJob;
use App\Models\Backup;
use App\Services\RestoreBackupService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class BackupController extends Controller
{

    /**
     * ═══════ Middleware للـ Permissions ═══════
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:' . Permission::VIEW_BACKUPS->value,     only: ['index']),
            new Middleware('can:' . Permission::CREATE_BACKUPS->value,   only: ['create']),
            new Middleware('can:' . Permission::DOWNLOAD_BACKUPS->value, only: ['download']),
            new Middleware('can:' . Permission::DELETE_BACKUPS->value,   only: ['destroy']),
            new Middleware('can:' . Permission::RESTORE_BACKUPS->value,  only: ['restore', 'previewRestore']),
        ];
    }

    public function index(Request $request)
    {
        // 1. بدء استعلام مرن
        $query = Backup::query();

        // 2. فلترة البحث باسم الملف
        if ($request->filled('search')) {
            $query->where('filename', 'like', '%' . $request->search . '%');
        }

        // 3. فلترة حسب حالة النسخة الاحتياطية (Status)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 4. فلترة حسب وجهة التخزين (Disk)
        if ($request->filled('disk')) {
            $query->where('disk', $request->disk);
        }

        // 5. تحديد عدد العناصر في الصفحة (مع حماية من القيم غير المنطقية)
        $allowedPerPage = [10, 25, 50, 100];
        $perPage = in_array($request->input('per_page'), $allowedPerPage)
            ? (int) $request->input('per_page')
            : 10;

        // 6. تنفيذ الاستعلام مع الترتيب، الترقيم، والحفاظ على معاملات الفلترة في روابط الصفحات
        $backups = $query->latest('created_at')
            ->paginate($perPage)
            ->withQueryString(); // ⚠️ هذا السطر ضروري جداً للحفاظ على الفلاتر عند تغيير الصفحة

        return view('dashboard.backups.index', compact('backups'));
    }


    public function create()
    {
        try {
            $filename = 'backup-' . now()->format('Y-m-d-His') . '.zip';
            $diskName = env('BACKUP_DISK', 'local');
            $backupName = config('backup.backup.name'); // ده بيرجع "codera-tech-dev"
            $filePath = $backupName . '/' . $filename;

            $backupRecord = Backup::create([
                'filename' => $filename,
                'disk' => $diskName,
                'path' => $filePath,
                'size' => 0,
                'type' => BackupType::Full,
                'status' => BackupStatus::Processing,
            ]);

            ProcessBackupJob::dispatch($backupRecord->id, $filename, $diskName);

            return back()->with('success', __('dashboard.backups.controller.messages.queued_success'));

        } catch (\Throwable $e) {
            return back()->with('error', __('dashboard.backups.controller.errors.create_failed') . $e->getMessage());
        }
    }

    public function download(Request $request)
    {
        $path = $request->input('path');
        $backup = Backup::where('path', $path)->firstOrFail();

        if (!Storage::disk($backup->disk)->exists($backup->path)) {
            abort(404, __('dashboard.backups.controller.errors.file_not_found_on_server'));
        }

        return Storage::disk($backup->disk)->download($backup->path);
    }

    public function destroy(Request $request)
    {
        $path = $request->input('path');
        $backup = Backup::where('path', $path)->firstOrFail();

        if (Storage::disk($backup->disk)->exists($backup->path)) {
            Storage::disk($backup->disk)->delete($backup->path);
        }

        $backup->delete();

        return back()->with('success', __('dashboard.backups.index.deleted'));
    }

    public function previewRestore(Request $request)
    {
        $request->validate(['path' => 'required|string']);
        $path = $request->input('path');

        $backup = Backup::where('path', $path)->where('status', BackupStatus::Completed)->first();
        if (!$backup) {
            return response()->json(['error' => __('dashboard.backups.controller.errors.invalid_or_incomplete')], 404);
        }

        try {
            $disk = Storage::disk($backup->disk);
            if (!$disk->exists($backup->path)) {
                return response()->json(['error' => __('dashboard.backups.controller.errors.file_not_found_actually')], 404);
            }

            $backupSize = $disk->size($backup->path);
            $tempDir = storage_path('app/backup-temp');
            if (!File::exists($tempDir))
                File::makeDirectory($tempDir, 0755, true);

            $tempZipPath = $tempDir . '/preview_' . uniqid() . '.zip';
            $stream = $disk->readStream($backup->path);
            file_put_contents($tempZipPath, stream_get_contents($stream));
            if (is_resource($stream))
                fclose($stream);

            $zip = new ZipArchive();
            $dbSize = 0;
            $fileCount = 0;
            $storageSize = 0;

            if ($zip->open($tempZipPath) === true) {
                for ($i = 0; $i < $zip->numFiles; $i++) {
                    $stat = $zip->statIndex($i);
                    $filename = $stat['name'];
                    $size = $stat['size'];

                    if (str_ends_with($filename, '/'))
                        continue;

                    $fileCount++;
                    if (str_contains($filename, 'db-dumps/')) {
                        $dbSize += $size;
                    } elseif (str_contains($filename, 'storage/') || str_contains($filename, 'files/')) {
                        $storageSize += $size;
                    }
                }
                $zip->close();
            }

            if (File::exists($tempZipPath))
                File::delete($tempZipPath);

            if ($fileCount === 0) {
                return response()->json(['error' => __('dashboard.backups.controller.errors.file_empty_or_corrupted')], 400);
            }

            $currentDbName = config('database.connections.mysql.database');
            $currentDbSizeQuery = DB::select("SELECT SUM(data_length + index_length) AS size FROM information_schema.tables WHERE table_schema = '{$currentDbName}'");
            $currentDbSize = $currentDbSizeQuery[0]->size ?? 0;

            $currentStorageSize = 0;
            $currentFileCount = 0;
            $includePath = storage_path();
            $excludePaths = [
                storage_path('app/backup-temp'),
                storage_path('framework/cache'),
                storage_path('framework/sessions'),
                storage_path('framework/views'),
                storage_path('logs'),
            ];

            if (File::exists($includePath)) {
                $iterator = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($includePath, \FilesystemIterator::SKIP_DOTS)
                );

                foreach ($iterator as $file) {
                    if (!$file->isFile())
                        continue;
                    $filePath = $file->getPathname();
                    $isExcluded = false;

                    foreach ($excludePaths as $excludePath) {
                        if (str_starts_with($filePath, $excludePath)) {
                            $isExcluded = true;
                            break;
                        }
                    }

                    if (!$isExcluded) {
                        $currentStorageSize += $file->getSize();
                        $currentFileCount++;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'current' => [
                    'db_size' => $this->formatBytes($currentDbSize),
                    'storage_size' => $this->formatBytes($currentStorageSize),
                    'file_count' => number_format($currentFileCount),
                ],
                'backup' => [
                    'total_size' => $this->formatBytes($backupSize),
                    'db_size' => $this->formatBytes($dbSize),
                    'storage_size' => $this->formatBytes($storageSize),
                    'file_count' => number_format($fileCount),
                ],
                'info' => [
                    'backup_date' => $backup->created_at ? $backup->created_at->format('Y-m-d H:i:s') : __('dashboard.backups.controller.messages.unknown_date'),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Preview Restore Error: ' . $e->getMessage());
            return response()->json(['error' => __('dashboard.backups.controller.errors.unexpected_failure') . $e->getMessage()], 500);
        }
    }

    /**
     * ═══════ تنفيذ عملية الاسترجاع مباشرة (Sync + Streaming — بدون Queue) ═══════
     *
     * ⚠️ العملية دي بتوقف تنفيذ الـ request لحد ما تخلص بالكامل (نجاح أو فشل)،
     * لكن دلوقتي بتبعت تحديث فوري (NDJSON — سطر JSON واحد لكل خطوة) أول
     * بأول عبر response()->stream()، بدل ما ترجع رد واحد في الآخر بس.
     *
     * ⚠️ حاسم جداً: أي كود بره الـ Closure اللي بنمررها لـ response()->stream()
     * بيتنفذ فوراً وقت إنشاء الـ Response (مش وقت إرساله للمتصفح)، فكل منطق
     * التنفيذ الفعلي وتحرير القفل (finally) لازم يكون *جوه* الـ Closure دي،
     * مش حواليها زي كان في النسخة القديمة (json response عادي).
     *
     * التحقق المبدئي بس (lock موجود / النسخة مش موجودة) بيرجع فوراً كـ JSON
     * عادي (409/404) قبل حتى ما نبدأ الـ stream — ده مقصود عشان الأخطاء
     * دي بسيطة وسريعة ومحتاجة ترجع فوراً من غير أي تعقيد streaming.
     *
     * كل خطوة بالتفصيل (بداية/نجاح/فشل) بتتسجل في storage/logs/laravel.log
     * تحت البادئة "[RestoreBackup]" — لو حصلت مشكلة، دور هناك الأول.
     */
    public function restore(Request $request)
    {
        $request->validate(['path' => 'required|string']);
        $path = $request->input('path');

        Log::info('[RestoreBackup] طلب استرجاع جديد وصل للـ Controller', [
            'path' => $path,
            'user_id' => $request->user()?->id,
        ]);

        // ⚠️ استخدام نفس الـ cache store المستقل عن MySQL (file) المستخدم في
        // الـ Service، عشان مانعتمدش على store ممكن يبقى غير متاح بعد drop_tables.
        $lockCache = Cache::store(RestoreBackupService::CACHE_STORE);

        if ($lockCache->has(RestoreBackupService::LOCK_KEY)) {
            Log::warning('[RestoreBackup] طلب استرجاع مرفوض: يوجد بالفعل عملية جارية', ['path' => $path]);
            return response()->json([
                'error' => 'يوجد بالفعل عملية استرجاع قيد التنفيذ، الرجاء الانتظار حتى تنتهي.'
            ], 409);
        }

        $backup = Backup::where('path', $path)->where('status', BackupStatus::Completed)->first();

        if (!$backup) {
            Log::error('[RestoreBackup] النسخة الاحتياطية غير موجودة أو غير مكتملة', ['path' => $path]);
            return response()->json(['error' => 'النسخة الاحتياطية غير موجودة أو غير مكتملة.'], 404);
        }

        $lockCache->put(RestoreBackupService::LOCK_KEY, true, now()->addMinutes(30));

        $backupId = $backup->id;

        // ═══ التنفيذ الفعلي والتحديثات اللحظية — كل حاجة جوه الـ Closure دي ═══
        return response()->stream(function () use ($backupId, $lockCache) {
            // منع أي output buffering يمنع الـ flush من الوصول فوراً للمتصفح
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            ignore_user_abort(true); // العملية تكمل حتى لو المستخدم قفل التاب/المتصفح

            $send = function (array $data) {
                echo json_encode($data, JSON_UNESCAPED_UNICODE) . "\n";
                if (ob_get_level() > 0) {
                    @ob_flush();
                }
                @flush();
            };

            try {
                $service = new RestoreBackupService($backupId, function (array $update) use ($send) {
                    $send(['type' => 'step', 'data' => $update]);
                });

                $result = $service->restore();

                $send([
                    'type' => 'final',
                    'data' => [
                        'success' => $result['status'] === 'completed',
                        'status' => $result['status'],
                        'message' => $result['message'],
                        'steps' => $result['steps'],
                    ],
                ]);

            } catch (\Throwable $e) {
                // خط دفاع أخير: أي حاجة غير متوقعة تحصل برة منطق الـ Service نفسه
                // (مثلاً الـ Service مقدرش حتى يتبني كائن منه).
                Log::critical('[RestoreBackup] خطأ غير متوقع خارج منطق الـ Service', [
                    'backup_id' => $backupId,
                    'exception_class' => get_class($e),
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                ]);

                $send([
                    'type' => 'final',
                    'data' => [
                        'success' => false,
                        'status' => 'failed',
                        'message' => 'حدث خطأ غير متوقع أثناء الاسترجاع: ' . $e->getMessage(),
                        'steps' => [],
                    ],
                ]);

            } finally {
                // خط دفاع إضافي: الـ Service بيحرر القفل في finally بتاعه هو كمان
                // (forget بتاع الـ Cache آمن يتنادى أكتر من مرة)، لكن ده احتياطي
                // لو حصل استثناء قبل ما نوصل حتى لبناء الـ Service.
                try {
                    $lockCache->forget(RestoreBackupService::LOCK_KEY);
                } catch (\Throwable $e) {
                    Log::warning('[RestoreBackup] تعذر تحرير القفل من الـ Controller: ' . $e->getMessage());
                }
            }
        }, 200, [
            'Content-Type' => 'application/x-ndjson',
            'Cache-Control' => 'no-cache',
            // مهم جداً لو عندك nginx قدام الـ app: يمنعه من عمل buffer للـ response
            // (من غيرها الـ streaming هيوصل كله دفعة واحدة في الآخر زي الأول بالظبط).
            'X-Accel-Buffering' => 'no',
        ]);
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}