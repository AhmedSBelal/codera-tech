<?php

namespace App\Jobs;

use App\Enums\BackupStatus;
use App\Models\Backup;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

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

            // ✅ نجيب حجم قاعدة البيانات "قبل" ما نشغل backup:run
            // (ده أدق حجم يعبّر عن اللي هيتاخد له نسخة فعلاً)
            $dbName = config('database.connections.mysql.database');
            $dbSizeQuery = DB::select(
                "SELECT SUM(data_length + index_length) AS size FROM information_schema.tables WHERE table_schema = '{$dbName}'"
            );
            $dbSize = $dbSizeQuery[0]->size ?? 0;

            // تشغيل أمر النسخ الاحتياطي
            $result = Artisan::call('backup:run', [
                '--filename' => $this->filename,
                '--only-to-disk' => $this->diskName,
            ]);

            if ($result === 0) {
                // ✅ نجاح تنفيذ أمر Artisan نفسه — ده مصدر الحقيقة الأساسي
                $backupRecord->update([
                    'status' => BackupStatus::Completed,
                    'db_size' => $dbSize,
                ]);

                // محاولة جلب حجم الملف فقط (بدون فشل العملية لو الملف اتأخر يظهر)
                $disk = Storage::disk($this->diskName);

                // اسم فولدر النسخة الاحتياطية كما هو معرف في config/backup.php
                $backupName = config('backup.backup.name');
                $filePath = $backupName . '/' . $this->filename;

                $fileFound = false;

                try {
                    if ($disk->exists($filePath)) {
                        $fileFound = true;
                    } else {
                        // بعض الأقراص (زي Google Drive) بتاخد كام ثانية لغاية ما الملف يظهر
                        sleep(3);
                        if ($disk->exists($filePath)) {
                            $fileFound = true;
                        }
                    }

                    if ($fileFound) {
                        $backupRecord->update([
                            'size' => $disk->size($filePath),
                        ]);
                    } else {
                        // ✅ استخدام الترجمة - تحذير فقط، مش فشل، لأن أمر Artisan نجح فعلاً
                        Log::warning(__('dashboard.backups.job.file_not_found'), [
                            'backup_id' => $this->backupId,
                            'path' => $filePath,
                        ]);
                    }
                } catch (\Throwable $e) {
                    // فشل في جلب الحجم فقط، مش فشل في النسخة الاحتياطية نفسها
                    Log::warning(__('dashboard.backups.job.file_size_check_failed') . $e->getMessage(), [
                        'backup_id' => $this->backupId,
                        'path' => $filePath,
                    ]);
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