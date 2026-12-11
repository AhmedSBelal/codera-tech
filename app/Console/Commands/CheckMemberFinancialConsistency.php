<?php

namespace App\Console\Commands;

use App\Models\GroupMember;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Console\Command;

/**
 * بيكشف العضويات اللي أرقامها مش متسقة. النقل بيرفض أي عضوية زي دي،
 * فشغّله قبل ما تفتح ميزة النقل للموظفين.
 *
 *   php artisan finance:check-members
 *   php artisan finance:check-members --member=83
 *   php artisan finance:check-members --fix
 */
class CheckMemberFinancialConsistency extends Command
{
    protected $signature = 'finance:check-members
        {--member= : رقم عضوية واحدة}
        {--fix : يعيد حساب paid/remaining/status من الدفعات (مش بيغير due_amount ولا total_cost)}';

    protected $description = 'Detect group members whose installments, payments and total_cost do not agree';

    public function handle(PaymentService $payments): int
    {
        $rows = [];

        GroupMember::query()
            ->with('installments')
            ->when($this->option('member'), fn ($q, $id) => $q->whereKey($id))
            ->chunkById(200, function ($members) use (&$rows, $payments) {
                foreach ($members as $member) {
                    $problems = $this->inspect($member);

                    if ($problems && $this->option('fix')) {
                        $payments->recalculateMember($member);
                        $member->load('installments');
                        $problems = $this->inspect($member);
                        if (! $problems) {
                            $problems = ['✓ اتصلحت بإعادة الحساب'];
                        }
                    }

                    foreach ($problems as $problem) {
                        $rows[] = [$member->id, $member->group_id, $member->student_id, $member->status?->value, $problem];
                    }
                }
            });

        if (! $rows) {
            $this->info('كل العضويات متسقة.');

            return self::SUCCESS;
        }

        $this->table(['member', 'group', 'student', 'status', 'problem'], $rows);
        $this->warn('الحالات اللي فيها "مجموع الأقساط ≠ التكلفة" لازم تتصلح يدويًا بعد مراجعة.');

        return self::FAILURE;
    }

    private function inspect(GroupMember $member): array
    {
        $paid = round((float) Payment::where('group_member_id', $member->id)->where('status', '!=', 'reversed')->sum('amount'), 2);
        $cost = round((float) $member->total_cost, 2);
        $problems = [];

        if ($paid - $cost > 0.01) {
            $problems[] = "المدفوع ({$paid}) أكبر من التكلفة ({$cost})";
        }

        if ($member->installments->isEmpty()) {
            if ($cost - $paid > 0.01) {
                $problems[] = "من غير أقساط وعليها متبقي " . round($cost - $paid, 2) . ' (هتتنقل كقسط واحد)';
            }

            return $problems;
        }

        $due = round((float) $member->installments->sum(fn ($i) => (float) $i->due_amount), 2);
        $instPaid = round((float) $member->installments->sum(fn ($i) => (float) $i->paid_amount), 2);
        $transferred = round((float) $member->installments->sum(fn ($i) => (float) $i->transferred_amount), 2);
        $remaining = round((float) $member->installments->sum(fn ($i) => (float) $i->remaining_amount), 2);

        if (abs($due - $cost) > 0.01) {
            $problems[] = "مجموع الأقساط ({$due}) ≠ التكلفة ({$cost})";
        }
        if (abs($instPaid - $paid) > 0.01) {
            $unlinked = Payment::where('group_member_id', $member->id)->whereNull('installment_id')->where('status', '!=', 'reversed')->count();
            $problems[] = "مدفوع الأقساط ({$instPaid}) ≠ الدفعات ({$paid})" . ($unlinked ? " — فيه {$unlinked} دفعة مش مربوطة بقسط" : '');
        }
        foreach ($member->installments as $installment) {
            if ((float) $installment->paid_amount - (float) $installment->due_amount > 0.01) {
                $problems[] = "القسط #{$installment->installment_number} مدفوع {$installment->paid_amount} من {$installment->due_amount}";
            }
        }
        if (abs(($due - $instPaid - $transferred) - $remaining) > 0.01) {
            $problems[] = "المتبقي المخزن ({$remaining}) ≠ المحسوب (" . round($due - $instPaid - $transferred, 2) . ')';
        }

        return $problems;
    }
}