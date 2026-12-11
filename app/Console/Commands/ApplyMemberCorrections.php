<?php

namespace App\Console\Commands;

use App\Enums\TransactionType;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * تصحيح العضويات اللي finance:check-members طلّعها (ديسمبر 2026).
 * أمر لمرة واحدة: الخطة مكتوبة صريحة تحت، عشان تتراجع قبل التنفيذ.
 *
 *   php artisan finance:apply-corrections                          ← dry run للمؤكد بس
 *   php artisan finance:apply-corrections --include-unconfirmed     ← dry run للكل
 *   php artisan finance:apply-corrections --execute --user=1
 *   php artisan finance:apply-corrections --execute --user=1 --only=211,289
 *
 * القواعد:
 *  - مفيش تعديل مباشر في paid_amount ولا مسح دفعات. الدفعة الزيادة بتتعكس
 *    بـ PaymentService::reversePayment فالفلوس بترجع المحفظة بقيد Reversal.
 *  - دفعة قديمة ملهاش حركة محفظة: بعد عكسها المبلغ بيتحط في المحفظة كـ Adjustment،
 *    عشان فلوس الطالب ما تختفيش.
 *  - كل عضوية في transaction لوحدها، ولو الفحص النهائي فشل بترجع.
 */
class ApplyMemberCorrections extends Command
{
    protected $signature = 'finance:apply-corrections
        {--execute : نفّذ فعلًا}
        {--user= : رقم المستخدم اللي هيتسجل كمنفّذ (مطلوب مع --execute)}
        {--only= : أرقام عضويات مفصولة بفاصلة}
        {--include-unconfirmed : يشمل الحالات اللي محتاجة تأكيد من الإيصالات}';

    protected $description = 'Apply the reviewed one-off financial corrections for inconsistent group members';

    /**
     * reverse: دفعات تتعكس (فلوسها ترجع المحفظة)
     * due:     installment_id => due_amount الصح
     * confirmed: false = محتاج تراجع الإيصالات/الخزنة قبل التنفيذ
     */
    private function plan(): array
    {
        return [
            // سداد زيادة على قسط متدفع بالكامل (8 ديسمبر، قبل حماية المبلغ ≤ المتبقي)
            211 => ['confirmed' => true, 'reverse' => [180, 181, 182, 183], 'due' => [],
                'why' => 'القسط اتدفع كامل في P95، وبعدين اتسدد عليه 3400 زيادة من المحفظة'],

            // القسط الأول اتدفع 3600 من 3000
            289 => ['confirmed' => true, 'reverse' => [184], 'due' => [],
                'why' => 'P184 (600) زيادة على القسط الأول؛ بترجع المحفظة وتتسدد على القسط التاني يدويًا'],

            // الأقساط = التكلفة + دفعة التسجيل، والطالب دفع التكلفة الصح بالظبط
            192 => ['confirmed' => true, 'reverse' => [], 'due' => [53 => 2500],
                'why' => 'القسط 4000 = 2500 + دفعة التسجيل 1500؛ المدفوع 2500 = التكلفة'],
            193 => ['confirmed' => true, 'reverse' => [], 'due' => [54 => 2500],
                'why' => 'نفس 192'],
            214 => ['confirmed' => true, 'reverse' => [], 'due' => [75 => 1500],
                'why' => 'القسط 2250 = 1500 + دفعة التسجيل 750؛ المدفوع 1500 = التكلفة'],
            215 => ['confirmed' => true, 'reverse' => [], 'due' => [76 => 1500],
                'why' => 'نفس 214'],
            216 => ['confirmed' => true, 'reverse' => [], 'due' => [77 => 1700],
                'why' => 'القسط 2200 = 1700 + دفعة التسجيل 500؛ المتبقي الصح 700'],

            // محتاجين تأكيد: الطالب دفع فعلًا أكتر من التكلفة
            196 => ['confirmed' => false, 'reverse' => [117], 'due' => [57 => 2500],
                'why' => 'P116 و P117 نفس المبلغ (1500) بفرق 10 دقايق؛ الأرجح تكرار'],
            183 => ['confirmed' => false, 'reverse' => [83, 91], 'due' => [43 => 900],
                'why' => 'القسط التالت 3600 = 900 + 2700؛ اتحصّل 2000 زيادة عليه'],
            213 => ['confirmed' => false, 'reverse' => [92], 'due' => [74 => 1500],
                'why' => 'القسط 3500 والتكلفة 1500؛ اتحصّل 1000 زيادة'],
        ];
    }

    public function handle(PaymentService $payments): int
    {
        $execute = (bool) $this->option('execute');
        $only = $this->option('only')
            ? array_map('intval', explode(',', $this->option('only')))
            : null;

        if ($execute) {
            $userId = (int) $this->option('user');
            if (! $userId || ! Auth::loginUsingId($userId)) {
                $this->error('مع --execute لازم --user=<id> لمستخدم موجود (بيتسجل في reversed_by و created_by).');

                return self::FAILURE;
            }
        }

        $failed = 0;

        foreach ($this->plan() as $memberId => $step) {
            if ($only && ! in_array($memberId, $only, true)) {
                continue;
            }

            if (! $step['confirmed'] && ! $this->option('include-unconfirmed')) {
                $this->line("<comment>#{$memberId} متأجل (محتاج تأكيد):</comment> {$step['why']}");
                continue;
            }

            $this->newLine();
            $this->info("#{$memberId} — {$step['why']}");

            try {
                $this->describe($memberId, $step);

                if ($execute) {
                    DB::transaction(fn () => $this->apply($memberId, $step, $payments));
                    $this->line('<info>  ✓ اتنفذ</info>');
                }
            } catch (\Throwable $e) {
                $failed++;
                $this->error("  ✗ {$e->getMessage()} (ما اتغيرش حاجة في العضوية دي)");
            }
        }

        $this->newLine();
        $this->line($execute
            ? 'خلص. شغّل php artisan finance:check-members للتأكيد.'
            : 'Dry run — مفيش حاجة اتغيرت. ضيف --execute --user=<id> للتنفيذ.');

        return $failed ? self::FAILURE : self::SUCCESS;
    }

    private function describe(int $memberId, array $step): void
    {
        $member = GroupMember::findOrFail($memberId);
        $this->line("  التكلفة {$member->total_cost}");

        foreach ($step['reverse'] as $paymentId) {
            $p = Payment::findOrFail($paymentId);
            $source = $p->account_transaction_id ? 'Reversal للمحفظة' : 'Adjustment للمحفظة (دفعة قديمة من غير حركة)';
            $this->line("  عكس P{$p->id} ({$p->amount}، قسط {$p->installment_id}) ← {$source}");
        }

        foreach ($step['due'] as $installmentId => $due) {
            $i = Installment::findOrFail($installmentId);
            $this->line("  قسط {$i->id}: due {$i->due_amount} ← {$due}");
        }
    }

    private function apply(int $memberId, array $step, PaymentService $payments): void
    {
        $member = GroupMember::whereKey($memberId)->lockForUpdate()->firstOrFail();
        $account = $member->student->account()->firstOrCreate([], ['balance' => 0]);

        // 1) عكس الدفعات الزيادة
        foreach ($step['reverse'] as $paymentId) {
            $payment = Payment::whereKey($paymentId)->lockForUpdate()->firstOrFail();

            if ((int) $payment->group_member_id !== $memberId) {
                throw new RuntimeException("P{$paymentId} مش تبع العضوية #{$memberId}");
            }
            if ($payment->status === 'reversed') {
                continue; // اتعكست في run قبل كده
            }

            $hadWalletTransaction = (bool) $payment->account_transaction_id;
            $payments->reversePayment($payment);

            if (! $hadWalletTransaction) {
                $account->credit((float) $payment->amount, [
                    'type' => TransactionType::Adjustment->value,
                    'notes' => "تحويل دفعة زائدة P{$payment->id} للمحفظة (تصحيح بيانات)",
                    'created_by' => Auth::id(),
                    'idempotency_key' => "correction-2026-12:payment-{$payment->id}",
                ]);
            }
        }

        // 2) تصحيح مبالغ الأقساط
        foreach ($step['due'] as $installmentId => $due) {
            $installment = Installment::whereKey($installmentId)->lockForUpdate()->firstOrFail();

            if ((int) $installment->group_member_id !== $memberId) {
                throw new RuntimeException("القسط {$installmentId} مش تبع العضوية #{$memberId}");
            }

            $paid = (float) $installment->payments()->where('status', '!=', 'reversed')->sum('amount');
            if ($paid - $due > 0.01) {
                throw new RuntimeException("القسط {$installmentId}: المدفوع ({$paid}) أكبر من المبلغ الجديد ({$due})");
            }

            $installment->forceFill(['due_amount' => round($due, 2)])->save();
        }

        $payments->recalculateMember($member->fresh());

        // 3) فحص نهائي
        $member->refresh()->load('installments');
        $cost = round((float) $member->total_cost, 2);
        $dueSum = round((float) $member->installments->sum('due_amount'), 2);
        $paid = $member->paid_amount;

        if (abs($dueSum - $cost) > 0.01) {
            throw new RuntimeException("بعد التصحيح: مجموع الأقساط {$dueSum} ≠ التكلفة {$cost}");
        }
        if ($paid - $cost > 0.01) {
            throw new RuntimeException("بعد التصحيح: المدفوع {$paid} لسه أكبر من التكلفة {$cost}");
        }
        foreach ($member->installments as $i) {
            if ((float) $i->paid_amount - (float) $i->due_amount > 0.01) {
                throw new RuntimeException("بعد التصحيح: القسط {$i->id} مدفوع {$i->paid_amount} من {$i->due_amount}");
            }
        }
    }
}