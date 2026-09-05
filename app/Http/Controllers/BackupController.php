<?php

namespace App\Http\Controllers;

use App\Enums\BackupStatus; // ⬅️ استيراد الـ Enums
use App\Enums\BackupType;
use App\Enums\Permission;
use App\Jobs\ProcessBackupJob;
use App\Models\Backup; // ⬅️ 1. استيراد الموديل
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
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
            $prefix = env('BACKUP_PATH_PREFIX', '');
            $filePath = $prefix . $filename;

            $backupRecord = Backup::create([
                'filename' => $filename,
                'disk' => $diskName,
                'path' => $filePath,
                'size' => 0,
                'type' => BackupType::Full,
                'status' => BackupStatus::Processing,
            ]);

            ProcessBackupJob::dispatch($backupRecord->id, $filename, $diskName);

            // ✅ استخدام الترجمة
            return back()->with('success', __('dashboard.backups.controller.messages.queued_success'));

        } catch (\Throwable $e) {
            // ✅ استخدام الترجمة
            return back()->with('error', __('dashboard.backups.controller.errors.create_failed') . $e->getMessage());
        }
    }

    public function download(Request $request)
    {
        $path = $request->input('path');
        $backup = Backup::where('path', $path)->firstOrFail();

        if (!Storage::disk($backup->disk)->exists($backup->path)) {
            // ✅ استخدام الترجمة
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

        return back()->with('success', __('dashboard.backups.index.deleted')); // موجودة مسبقاً في index
    }

    public function previewRestore(Request $request)
    {
        $request->validate(['path' => 'required|string']);
        $path = $request->input('path');

        $backup = Backup::where('path', $path)->where('status', BackupStatus::Completed)->first();
        if (!$backup) {
            // ✅ استخدام الترجمة
            return response()->json(['error' => __('dashboard.backups.controller.errors.invalid_or_incomplete')], 404);
        }

        try {
            $disk = Storage::disk($backup->disk);
            if (!$disk->exists($backup->path)) {
                // ✅ استخدام الترجمة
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
                // ✅ استخدام الترجمة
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
                    // ✅ استخدام الترجمة
                    'backup_date' => $backup->created_at ? $backup->created_at->format('Y-m-d H:i:s') : __('dashboard.backups.controller.messages.unknown_date'),
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Preview Restore Error: ' . $e->getMessage());
            // ✅ استخدام الترجمة
            return response()->json(['error' => __('dashboard.backups.controller.errors.unexpected_failure') . $e->getMessage()], 500);
        }
    }

    public function restore(Request $request)
    {
        $request->validate(['path' => 'required|string']);
        $path = $request->input('path');

        $backup = Backup::where('path', $path)->where('status', BackupStatus::Completed)->firstOrFail();

        try {
            // ✅ استخدام الترجمة في السجلات
            logger()->info(__('dashboard.backups.controller.logs.creating_emergency'));
            $backupResult = Artisan::call('backup:run', ['--only-to-disk' => $backup->disk]);

            if ($backupResult !== 0) {
                // ✅ استخدام الترجمة
                throw new \Exception(__('dashboard.backups.controller.errors.emergency_backup_failed'));
            }

            $tempDir = storage_path('app/backup-temp');
            if (!File::exists($tempDir))
                File::makeDirectory($tempDir, 0755, true);

            $zipPath = $tempDir . '/restore_' . uniqid() . '.zip';

            $fileContent = Storage::disk($backup->disk)->get($backup->path);

            if ($fileContent === null) {
                // ✅ استخدام الترجمة
                throw new \Exception(__('dashboard.backups.controller.errors.download_failed'));
            }

            file_put_contents($zipPath, $fileContent);

            $zip = new ZipArchive();
            if ($zip->open($zipPath) !== true) {
                // ✅ استخدام الترجمة
                throw new \Exception(__('dashboard.backups.controller.errors.cannot_open_zip'));
            }

            $extractPath = $tempDir . '/extract_' . uniqid();
            File::makeDirectory($extractPath, 0755, true);
            $zip->extractTo($extractPath);
            $zip->close();

            $dbDumpFile = null;
            $files = File::allFiles($extractPath . '/db-dumps');
            foreach ($files as $file) {
                if (str_ends_with($file->getFilename(), '.sql') || str_ends_with($file->getFilename(), '.sql.gz')) {
                    $dbDumpFile = $file->getPathname();
                    break;
                }
            }

            if (!$dbDumpFile) {
                // ✅ استخدام الترجمة
                throw new \Exception(__('dashboard.backups.controller.errors.db_dump_not_found'));
            }

            $dbName = config('database.connections.mysql.database');
            $dbUser = config('database.connections.mysql.username');
            $dbPass = config('database.connections.mysql.password');
            $dbHost = config('database.connections.mysql.host');

            DB::statement("SET FOREIGN_KEY_CHECKS=0;");
            $tables = DB::select('SHOW TABLES');
            foreach ($tables as $table) {
                $tableName = array_values((array) $table)[0];
                DB::statement("DROP TABLE IF EXISTS `$tableName`");
            }
            DB::statement("SET FOREIGN_KEY_CHECKS=1;");

            $command = "mysql --user={$dbUser} --password={$dbPass} --host={$dbHost} {$dbName} < " . escapeshellarg($dbDumpFile);
            if (str_ends_with($dbDumpFile, '.gz')) {
                $command = "zcat " . escapeshellarg($dbDumpFile) . " | mysql --user={$dbUser} --password={$dbPass} --host={$dbHost} {$dbName}";
            }

            $process = proc_open($command, [], $pipes);
            $status = proc_close($process);
            if ($status !== 0) {
                // ✅ استخدام الترجمة
                throw new \Exception(__('dashboard.backups.controller.errors.db_import_failed'));
            }

            $storageExtractPath = $extractPath . '/storage';
            if (File::exists($storageExtractPath)) {
                File::cleanDirectory(storage_path('app'));
                File::copyDirectory($storageExtractPath, storage_path('app'));
            }

            File::deleteDirectory($extractPath);
            File::delete($zipPath);

            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');

            $backup->update(['status' => BackupStatus::Completed]);

            // ✅ استخدام الترجمة
            return back()->with('success', __('dashboard.backups.controller.messages.restore_success'));

        } catch (\Exception $e) {
            if (isset($extractPath) && File::exists($extractPath))
                File::deleteDirectory($extractPath);
            if (isset($zipPath) && File::exists($zipPath))
                File::delete($zipPath);

            // ✅ استخدام الترجمة في السجلات والرسالة
            logger()->error(__('dashboard.backups.controller.logs.restore_failed') . $e->getMessage());
            return back()->with('error', __('dashboard.backups.controller.errors.restore_failed') . $e->getMessage());
        }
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