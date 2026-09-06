<?php

namespace App\Jobs;

use App\Services\RestoreBackupService;
use App\Support\RestoreProgressStore;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class RestoreBackupJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 10800;   // زي الـ lock TTL بالظبط
    public int $tries = 1;        // ممنوع أي retry تلقائي لعملية استرجاع فاشلة

    public function __construct(
        public string $restoreId,
        public int $backupId,
        public string $lockOwner, // التوكن اللي هيسمح بتحرير نفس الـ lock من هنا
    ) {}

    public function handle(): void
    {
        $progress = new RestoreProgressStore($this->restoreId);
        $progress->markStarted();

        try {
            $service = new RestoreBackupService(
                $this->backupId,
                fn (array $update) => $progress->updateStep($update)
            );

            $result = $service->restore();
            $progress->markFinished($result);

        } catch (\Throwable $e) {
            Log::critical(__('dashboard.backups.job.restore.unexpected_error_log'), [
                'restore_id' => $this->restoreId,
                'message' => $e->getMessage(),
            ]);
            $progress->markFailed(__('dashboard.backups.job.restore.unexpected_error_message') . $e->getMessage());

        } finally {
            // ⚠️ نفس الـ lock اللي اتاخد في الـ Controller، بس دلوقتي بنعيد
            // بناءه بنفس الـ owner token عشان نقدر نحرره من الـ process ده
            // (الـ Job)، مش من نفس الـ request اللي بدأه.
            try {
                Cache::store(RestoreBackupService::CACHE_STORE)
                    ->restoreLock(RestoreBackupService::LOCK_KEY, $this->lockOwner)
                    ->release();
            } catch (\Throwable $e) {
                Log::warning(__('dashboard.backups.job.restore.lock_release_failed') . $e->getMessage());
            }
        }
    }

    public function failed(\Throwable $exception): void
    {
        // لو الـ Job فشل بطريقة قاتلة (مش من جوه try/catch، زي OOM مثلاً)
        (new RestoreProgressStore($this->restoreId))
            ->markFailed(__('dashboard.backups.job.restore.job_failed_unexpectedly') . $exception->getMessage());
    }
}