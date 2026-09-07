<?php

namespace App\Support;

use App\Services\RestoreBackupService;
use Illuminate\Support\Facades\Cache;

/**
 * تخزين حالة/تقدم عملية الاسترجاع في الـ file cache — بعيد تماماً عن
 * MySQL لأنه هو نفسه اللي بيتم حذفه واستيراده أثناء العملية.
 */
class RestoreProgressStore
{
    protected string $key;

    public function __construct(protected string $restoreId)
    {
        $this->key = "restore_progress:{$restoreId}";
    }

    public function markQueued(int $backupId): void
    {
        $this->put([
            'restore_id' => $this->restoreId,
            'backup_id' => $backupId,
            'status' => 'queued',
            'message' => null,
            'steps' => [],
        ]);
    }

    public function markStarted(): void
    {
        $this->merge(['status' => 'running']);
    }

    public function updateStep(array $update): void
    {
        $data = $this->get();
        $steps = $data['steps'] ?? [];
        $steps[$update['key']] = $update;
        $this->merge(['steps' => $steps]);
    }

    public function markFinished(array $result): void
    {
        $this->merge([
            'status' => $result['status'],   // completed | failed
            'message' => $result['message'],
        ]);
    }

    public function markFailed(string $message): void
    {
        $this->merge(['status' => 'failed', 'message' => $message]);
    }

    public function get(): array
    {
        return Cache::store(RestoreBackupService::CACHE_STORE)->get($this->key, []);
    }

    protected function put(array $data): void
    {
        Cache::store(RestoreBackupService::CACHE_STORE)->put($this->key, $data, now()->addHours(4));
    }

    protected function merge(array $partial): void
    {
        $data = array_merge($this->get(), $partial);
        $this->put($data);
    }
}
