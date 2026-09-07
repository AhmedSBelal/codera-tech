<?php

namespace App\Http\Controllers;

use App\Enums\BackupStatus;
use App\Enums\BackupType;
use App\Enums\Permission;
use App\Jobs\ProcessBackupJob;
use App\Jobs\RestoreBackupJob;
use App\Models\Backup;
use App\Services\RestoreBackupService;
use App\Support\RestoreProgressStore;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class BackupController extends Controller
{
    /**
     * ═══════ Middleware للـ Permissions ═══════
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:'.Permission::VIEW_BACKUPS->value, only: ['index']),
            new Middleware('can:'.Permission::CREATE_BACKUPS->value, only: ['create']),
            new Middleware('can:'.Permission::DOWNLOAD_BACKUPS->value, only: ['download']),
            new Middleware('can:'.Permission::DELETE_BACKUPS->value, only: ['destroy']),
            new Middleware('can:'.Permission::RESTORE_BACKUPS->value, only: ['restore', 'previewRestore']),
        ];
    }

    public function index(Request $request)
    {
        $query = Backup::query();

        if ($request->filled('search')) {
            $query->where('filename', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('disk')) {
            $query->where('disk', $request->disk);
        }

        $allowedPerPage = [10, 25, 50, 100];
        $perPage = in_array($request->input('per_page'), $allowedPerPage)
            ? (int) $request->input('per_page')
            : 10;

        $backups = $query->latest('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return view('dashboard.backups.index', compact('backups'));
    }

    public function create()
    {
        try {
            $filename = 'backup-'.now()->format('Y-m-d-His').'.zip';
            $diskName = env('BACKUP_DISK', 'local');
            $backupName = config('backup.backup.name');
            $filePath = $backupName.'/'.$filename;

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
            return back()->with('error', __('dashboard.backups.controller.errors.create_failed').$e->getMessage());
        }
    }

    public function download(Request $request)
    {
        $path = $request->input('path');
        $backup = Backup::where('path', $path)->firstOrFail();

        if (! Storage::disk($backup->disk)->exists($backup->path)) {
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
        if (! $backup) {
            return response()->json(['error' => __('dashboard.backups.controller.errors.invalid_or_incomplete')], 404);
        }

        try {
            $disk = Storage::disk($backup->disk);
            if (! $disk->exists($backup->path)) {
                return response()->json(['error' => __('dashboard.backups.controller.errors.file_not_found_actually')], 404);
            }

            $backupSize = $disk->size($backup->path);

            // ✅ لو النسخة عندها db_size محفوظ (اتحسب وقت الإنشاء)، منستخدمهوش
            // من الـ zip، ونكتفي بمسح الـ zip لحساب storage_size و file_count بس.
            // لو مفيش (نسخة قديمة قبل التعديل)، نرجع للطريقة القديمة كاملة كـ fallback.
            if ($backup->db_size !== null) {
                $dbSize = (int) $backup->db_size;
                [$fileCount, $storageSize] = $this->scanZipForStorageStats($disk, $backup->path);
            } else {
                [$dbSize, $storageSize, $fileCount] = $this->scanZipFully($disk, $backup->path);
            }

            if ($fileCount === 0) {
                return response()->json(['error' => __('dashboard.backups.controller.errors.file_empty_or_corrupted')], 400);
            }

            $currentDbName = config('database.connections.mysql.database');
            $currentDbSizeQuery = DB::select("SELECT SUM(data_length + index_length) AS size FROM information_schema.tables WHERE table_schema = '{$currentDbName}'");
            $currentDbSize = $currentDbSizeQuery[0]->size ?? 0;

            $currentStorageSize = 0;
            $currentFileCount = 0;
            $includePath = storage_path();

            // نفس الاستبعادات المستخدمة فعلياً في backup:run (config/backup.php)
            // عشان الرقم اللي بيتعرض يمثل فعلاً "اللي هيتاخد له باك أب" مش كل storage.
            $excludePaths = array_map(
                fn ($path) => rtrim($path, '/\\'),
                config('backup.backup.source.files.exclude', [])
            );

            if (File::exists($includePath)) {
                $iterator = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($includePath, \FilesystemIterator::SKIP_DOTS)
                );

                foreach ($iterator as $file) {
                    if (! $file->isFile()) {
                        continue;
                    }
                    $filePath = $file->getPathname();
                    $isExcluded = false;

                    foreach ($excludePaths as $excludePath) {
                        if (str_starts_with($filePath, $excludePath)) {
                            $isExcluded = true;
                            break;
                        }
                    }

                    if (! $isExcluded) {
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
                ],
            ]);

        } catch (\Exception $e) {
            Log::error('Preview Restore Error: '.$e->getMessage());

            return response()->json(['error' => __('dashboard.backups.controller.errors.unexpected_failure').$e->getMessage()], 500);
        }
    }

    /**
     * تنزيل الـ zip ومسحه لحساب storage_size و file_count بس
     * (مستخدمة لما يكون db_size محفوظ مسبقاً على الـ backup نفسه).
     *
     * @return array{0: int, 1: int} [$fileCount, $storageSize]
     */
    private function scanZipForStorageStats($disk, string $backupPath): array
    {
        $tempZipPath = $this->downloadBackupToTemp($disk, $backupPath);

        $fileCount = 0;
        $storageSize = 0;

        $zip = new ZipArchive;
        if ($zip->open($tempZipPath) === true) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                $filename = $stat['name'];
                $size = $stat['size'];

                if (str_ends_with($filename, '/')) {
                    continue;
                }

                $fileCount++;
                if (str_contains($filename, 'storage/') || str_contains($filename, 'files/')) {
                    $storageSize += $size;
                }
            }
            $zip->close();
        }

        if (File::exists($tempZipPath)) {
            File::delete($tempZipPath);
        }

        return [$fileCount, $storageSize];
    }

    /**
     * fallback: نفس المنطق القديم بالكامل (للنسخ القديمة اللي معهاش db_size محفوظ).
     *
     * @return array{0: int, 1: int, 2: int} [$dbSize, $storageSize, $fileCount]
     */
    private function scanZipFully($disk, string $backupPath): array
    {
        $tempZipPath = $this->downloadBackupToTemp($disk, $backupPath);

        $dbSize = 0;
        $fileCount = 0;
        $storageSize = 0;

        $zip = new ZipArchive;
        if ($zip->open($tempZipPath) === true) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                $filename = $stat['name'];
                $size = $stat['size'];

                if (str_ends_with($filename, '/')) {
                    continue;
                }

                $fileCount++;
                if (str_contains($filename, 'db-dumps/')) {
                    $dbSize += $size;
                } elseif (str_contains($filename, 'storage/') || str_contains($filename, 'files/')) {
                    $storageSize += $size;
                }
            }
            $zip->close();
        }

        if (File::exists($tempZipPath)) {
            File::delete($tempZipPath);
        }

        return [$dbSize, $storageSize, $fileCount];
    }

    /**
     * تنزيل ملف الباك أب من الـ disk لملف مؤقت محلي، وترجع مساره.
     */
    private function downloadBackupToTemp($disk, string $backupPath): string
    {
        $tempDir = storage_path('backup-temp');
        if (! File::exists($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }

        $tempZipPath = $tempDir.'/preview_'.uniqid().'.zip';
        $remoteStream = $disk->readStream($backupPath);

        if ($remoteStream === null || $remoteStream === false) {
            throw new \Exception(__('dashboard.backups.controller.errors.file_not_found_actually'));
        }

        $localStream = fopen($tempZipPath, 'w+');
        stream_copy_to_stream($remoteStream, $localStream);

        fclose($localStream);
        if (is_resource($remoteStream)) {
            fclose($remoteStream);
        }

        return $tempZipPath;
    }

    public function restore(Request $request)
    {
        $request->validate(['path' => 'required|string']);
        $path = $request->input('path');

        $lock = Cache::store(RestoreBackupService::CACHE_STORE)
            ->lock(RestoreBackupService::LOCK_KEY, RestoreBackupService::LOCK_TTL_SECONDS);

        if (! $lock->get()) {
            return response()->json([
                'error' => __('dashboard.backups.controller.errors.restore_in_progress'),
            ], 409);
        }

        $backup = Backup::where('path', $path)->where('status', BackupStatus::Completed)->first();

        if (! $backup) {
            $lock->release();

            return response()->json(['error' => __('dashboard.backups.controller.errors.backup_not_found_or_incomplete')], 404);
        }

        $restoreId = (string) Str::uuid();
        (new RestoreProgressStore($restoreId))->markQueued($backup->id);

        // ⚠️ $lock->owner() بيرجع التوكن اللي الـ Job محتاجه عشان يحرر
        // نفس الـ lock ده تحديداً لاحقاً، من process تاني (queue worker).
        RestoreBackupJob::dispatch($restoreId, $backup->id, $lock->owner())
            ->onConnection('restore')
            ->onQueue('restores');

        // بيرجع فوراً — أقل من ثانية، مفيش أي انتظار هنا
        return response()->json(['restore_id' => $restoreId]);
    }

    public function restoreStatus(string $restoreId)
    {
        $data = (new RestoreProgressStore($restoreId))->get();

        if (empty($data)) {
            return response()->json(['error' => __('dashboard.backups.controller.errors.request_not_found_or_expired')], 404);
        }

        return response()->json($data);
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision).' '.$units[$pow];
    }
}
