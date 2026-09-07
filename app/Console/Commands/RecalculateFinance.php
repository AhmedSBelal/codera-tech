<?php

namespace App\Console\Commands;

use App\Models\GroupMember;
use App\Services\PaymentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecalculateFinance extends Command
{
    /**
     * php artisan finance:recalculate --dry-run     ← يعرض بس، مبيحفظش
     * php artisan finance:recalculate                ← يعرض ويصلّح فعليًا
     * php artisan finance:recalculate --group-member=42   ← عضو واحد بس (تجربة)
     */
    protected $signature = 'finance:recalculate
                            {--dry-run : اعرض الفروق من غير ما تحفظ أي حاجة}
                            {--group-member= : اعمل الأمر على عضو واحد بس (لأغراض التجربة)}';

    protected $description = 'إعادة حساب installments.paid_amount/remaining_amount/status و group_members.total_paid/last_payment_at من جدول payments مباشرة (مصدر الحقيقة الوحيد).';

    public function handle(PaymentService $paymentService): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $singleId = $this->option('group-member');

        $this->warn('⚠️  خد Backup من الداتابيز قبل ما تشغل الأمر ده بدون --dry-run.');
        $this->info($dryRun ? '🔍 Dry run - مفيش أي حاجة هتتحفظ.' : '⚙️  جاري إعادة الحساب...');
        $this->newLine();

        $baseQuery = GroupMember::query()->with(['installments.payments', 'payments']);

        if ($singleId) {
            $baseQuery->whereKey($singleId);
        }

        $total = (clone $baseQuery)->count();

        if ($total === 0) {
            $this->warn('مفيش أعضاء مطابقين للفلتر ده.');

            return self::SUCCESS;
        }

        $checked = 0;
        $inconsistent = 0;
        $fixed = 0;
        $errors = [];

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $baseQuery->chunkById(200, function ($members) use ($paymentService, $dryRun, $bar, &$checked, &$inconsistent, &$fixed, &$errors) {
            foreach ($members as $member) {
                $checked++;
                $bar->advance();

                try {
                    $storedTotalPaid = round((float) $member->total_paid, 2);
                    $actualTotalPaid = round((float) $member->payments->sum('amount'), 2);

                    $installmentMismatches = [];

                    foreach ($member->installments as $installment) {
                        $storedPaid = round((float) $installment->paid_amount, 2);
                        $actualPaid = round((float) $installment->payments->sum('amount'), 2);

                        // القسط اللي due_amount = 0 وحالته لسه pending (باقي
                        // من قبل إصلاح خصم الـ 100%) يتحسب هنا كمشكلة برضه.
                        $dueZeroButNotPaid = (float) $installment->due_amount <= 0
                            && $installment->status?->value !== 'paid';

                        if (abs($storedPaid - $actualPaid) > 0.01 || $dueZeroButNotPaid) {
                            $installmentMismatches[] = $installment->id;
                        }
                    }

                    $hasMismatch = abs($storedTotalPaid - $actualTotalPaid) > 0.01 || ! empty($installmentMismatches);

                    if (! $hasMismatch) {
                        continue;
                    }

                    $inconsistent++;

                    $this->newLine();
                    $this->line(sprintf(
                        '  Member #%d (student_id=%d): total_paid %.2f → %.2f%s',
                        $member->id,
                        $member->student_id,
                        $storedTotalPaid,
                        $actualTotalPaid,
                        $installmentMismatches
                            ? ' | installments بتحتاج تصحيح: '.implode(',', $installmentMismatches)
                            : ''
                    ));

                    if (! $dryRun) {
                        DB::transaction(function () use ($paymentService, $member) {
                            $paymentService->recalculateMember($member);
                        });
                        $fixed++;
                    }
                } catch (\Throwable $e) {
                    $errors[] = "Member #{$member->id}: {$e->getMessage()}";
                }
            }
        });

        $bar->finish();
        $this->newLine(2);

        $this->table(
            ['المقياس', 'العدد'],
            [
                ['تم فحصهم', $checked],
                ['فيهم تعارض', $inconsistent],
                [$dryRun ? 'هيتصلحوا لو شغلت الأمر بدون --dry-run' : 'اتصلحوا فعليًا', $fixed ?: ($dryRun ? $inconsistent : 0)],
                ['أخطاء', count($errors)],
            ]
        );

        if ($errors) {
            $this->error('حصلت أخطاء في الحالات دي:');
            foreach ($errors as $error) {
                $this->error("  - {$error}");
            }
        }

        if ($dryRun && $inconsistent > 0) {
            $this->comment('شغّل الأمر من غير --dry-run عشان تطبّق التصحيح فعليًا.');
        }

        return self::SUCCESS;
    }
}
