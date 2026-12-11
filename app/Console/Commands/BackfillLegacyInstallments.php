<?php

namespace App\Console\Commands;

use App\Enums\InstallmentStatus;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Lecture;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * بيدّي كل عضوية قديمة ملهاش أقساط قسط واحد بقيمة total_cost، ويربط بيه
 * دفعاتها اللي مش مربوطة بقسط، ويعيد الحساب. كده الأقساط تبقى مصدر واحد
 * لكل العضويات (الإحصائيات، المتأخرات، النقل).
 *
 *   php artisan finance:backfill-installments              ← dry run (مفيش كتابة)
 *   php artisan finance:backfill-installments --execute
 *   php artisan finance:backfill-installments --execute --lecture=1
 *
 * العضويات اللي المدفوع فيها أكبر من التكلفة بتتخطى ومحتاجة مراجعة يدوية.
 */
class BackfillLegacyInstallments extends Command
{
    protected $signature = 'finance:backfill-installments
        {--execute : نفّذ فعلًا (من غيره بيعرض اللي هيحصل بس)}
        {--lecture=1 : رقم المحاضرة اللي القسط مستحق عندها}';

    protected $description = 'Create a single installment for legacy group members that have none';

    public function handle(PaymentService $payments): int
    {
        $execute = (bool) $this->option('execute');
        $lecture = max(1, (int) $this->option('lecture'));
        $rows = [];
        $done = 0;
        $skipped = 0;

        GroupMember::query()
            ->whereDoesntHave('installments')
            ->orderBy('id')
            ->chunkById(200, function ($members) use ($execute, $lecture, $payments, &$rows, &$done, &$skipped) {
                foreach ($members as $member) {
                    $cost = round((float) $member->total_cost, 2);
                    $paid = round((float) Payment::where('group_member_id', $member->id)
                        ->where('status', '!=', 'reversed')
                        ->sum('amount'), 2);

                    if ($paid - $cost > 0.01) {
                        $rows[] = [$member->id, $member->group_id, $member->status?->value, $cost, $paid, 'تخطي: المدفوع أكبر من التكلفة'];
                        $skipped++;
                        continue;
                    }

                    $rows[] = [$member->id, $member->group_id, $member->status?->value, $cost, $paid, $execute ? 'اتعمل' : 'هيتعمل'];

                    if (! $execute) {
                        continue;
                    }

                    DB::transaction(function () use ($member, $cost, $lecture, $payments) {
                        $member = GroupMember::whereKey($member->id)->lockForUpdate()->firstOrFail();

                        if ($member->installments()->exists()) {
                            return; // اتعمل في run تاني
                        }

                        $dueDate = Lecture::where('group_id', $member->group_id)
                            ->where('lecture_number', $lecture)
                            ->value('date');

                        $installment = Installment::create([
                            'group_member_id' => $member->id,
                            'installment_number' => 1,
                            'due_amount' => $cost,
                            'paid_amount' => 0,
                            'remaining_amount' => $cost,
                            'transferred_amount' => 0,
                            'due_on_lecture_number' => $lecture,
                            'due_date' => $dueDate,
                            'status' => InstallmentStatus::PENDING->value,
                        ]);

                        Payment::where('group_member_id', $member->id)
                            ->whereNull('installment_id')
                            ->update(['installment_id' => $installment->id]);

                        $payments->recalculateMember($member);
                    });

                    $done++;
                }
            });

        if (! $rows) {
            $this->info('مفيش عضويات من غير أقساط.');

            return self::SUCCESS;
        }

        $this->table(['member', 'group', 'status', 'total_cost', 'paid', 'result'], $rows);
        $this->line(($execute ? "اتعمل: {$done}" : 'Dry run — شغّل بـ --execute للتنفيذ') . " | اتخطى: {$skipped}");

        return self::SUCCESS;
    }
}