<?php

namespace App\Console\Commands;

use App\Enums\InstallmentStatus;
use App\Models\Installment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class MarkOverdueInstallments extends Command
{
    protected $signature = 'installments:mark-overdue';

    protected $description = 'يحوّل حالة الأقساط اللي فات معادها ولسه متدفعتش لـ overdue';

    public function handle(): int
    {
        $this->info('بدء فحص الأقساط المتأخرة...');

        $today = now()->startOfDay();

        $query = Installment::whereIn('status', [
                InstallmentStatus::PENDING->value,
                InstallmentStatus::PartiallyPaid->value,
            ])
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $today);

        $count = $query->count();

        if ($count === 0) {
            $this->info('مفيش أقساط متأخرة تتحدث دلوقتي.');
            return self::SUCCESS;
        }

        $updated = 0;

        $query->chunkById(200, function ($installments) use (&$updated) {
            foreach ($installments as $installment) {
                try {
                    $installment->status = InstallmentStatus::OVERDUE->value;
                    $installment->save();
                    $updated++;
                } catch (\Throwable $e) {
                    Log::error('فشل تحديث حالة القسط المتأخر', [
                        'installment_id' => $installment->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        });

        $this->info("تم تحديث {$updated} من أصل {$count} قسط لحالة overdue.");

        return self::SUCCESS;
    }
}