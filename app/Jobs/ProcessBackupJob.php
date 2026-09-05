<?php

namespace App\Jobs;

use App\Models\Backup;
use App\Enums\BackupStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProcessBackupJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // ⚠️ مهم جداً: إعطاء المهمة وقت كافٍ (مثلاً 10 دقائق) قبل أن يقوم النظام بقتلها
    public $timeout = 600; 

    // ⚠️ مهم جداً: منع إعادة المحاولة التلقائية لتجنب إنشاء نسخ احتياطية مكررة أو تالفة
    public $tries = 1; 

    protected $backupId;
    protected $filename;
    protected $diskName;

    public function __construct($backupId, $filename, $diskName)
    {
        $this->backupId = $backupId;
        $this->filename = $filename;
        $this->diskName = $diskName;
    }

    public function handle()
    {
        $backupRecord = Backup::find($this->backupId);
        
        if (!$backupRecord) {
            // ✅ استخدام الترجمة
            Log::warning(__('dashboard.backups.job.record_not_found'));
            return;
        }

        try {
            // تشغيل أمر النسخ الاحتياطي
            $result = Artisan::call('backup:run', [
                '--filename' => $this->filename,
                '--only-to-disk' => $this->diskName,
            ]);

            if ($result === 0) {
                // ✅ نجاح العملية
                $disk = Storage::disk($this->diskName);
                // ملاحظة: تأكد أن هذا المسار يطابق ما ينتجه Spatie Backup (عادة يكون اسم المجلد هو اسم التطبيق في config/backup.php)
                $filePath = env('BACKUP_PATH_PREFIX', '') . $this->filename;

                if ($disk->exists($filePath)) {
                    $backupRecord->update([
                        'size'   => $disk->size($filePath),
                        'status' => BackupStatus::Completed,
                    ]);
                } else {
                    // ✅ استخدام الترجمة
                    $backupRecord->update([
                        'status' => BackupStatus::Failed,
                    ]);
                    throw new \Exception(__('dashboard.backups.job.file_not_found'));
                }
            } else {
                // ✅ استخدام الترجمة مع تمرير المتغير :code
                $backupRecord->update([
                    'status' => BackupStatus::Failed,
                ]);
                throw new \Exception(__('dashboard.backups.job.artisan_failed', ['code' => $result]));
            }

        } catch (\Throwable $e) {
            // ❌ فشل العملية
            // ✅ استخدام الترجمة
            Log::error(__('dashboard.backups.job.failed') . $e->getMessage(), [
                'backup_id' => $this->backupId,
                'exception' => $e
            ]);
            
            $backupRecord->update([
                'status' => BackupStatus::Failed,
            ]);
        }
    }
}