<?php

namespace App\Services;

use App\Enums\InstallmentStatus;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

/**
 * PaymentService
 *
 * القاعدة الوحيدة اللي كل حاجة هنا بتلتزم بيها:
 *
 *   - "payments" هو مصدر الحقيقة الوحيد للفلوس اللي اتدفعت فعليًا.
 *   - "installments.paid_amount" و "remaining_amount" و "status" قيم
 *     محسوبة دايمًا من SUM(payments) الخاصة بالقسط - مش بتتحدث يدويًا
 *     في أي مكان تاني.
 *   - "group_members.total_paid" مجرد Cache بيتحدث من نفس المصدر.
 *
 * أي Controller يسجل/يعدل/يحذف دفعة لازم يعدي من هنا، ومفيش استثناء.
 */
class PaymentService
{
    /**
     * تسجيل دفعة جديدة لعضو في جروب، وتوزيعها تلقائيًا على الأقساط
     * المفتوحة (الأقدم أولًا)، مع إعادة حساب كل حاجة مرتبطة بيها.
     *
     * $data يقبل:
     *   amount (required), payment_date, payment_method, transaction_id,
     *   receipt_image, notes, received_by, installment_id (اختياري - لو
     *   عايز الدفعة دي تتوجه لقسط معين الأول قبل باقي الأقساط).
     *
     * @return Payment[] الدفعات اللي اتعملت فعليًا (ممكن تكون أكتر من
     *                   واحدة لو المبلغ اتوزع على أكتر من قسط)
     */
    public function recordPayment(GroupMember $member, array $data): array
    {
        $amount = round((float) $data['amount'], 2);

        if ($amount <= 0) {
            throw new \InvalidArgumentException('Payment amount must be greater than zero.');
        }

        return DB::transaction(function () use ($member, $data, $amount) {
            // نقفل صف العضو والأقساط بتاعته عشان نمنع Race Condition
            // لو حصل تسجيل دفعتين في نفس اللحظة.
            $member = GroupMember::whereKey($member->id)->lockForUpdate()->first();

            $installments = $member->installments()
                ->orderBy('installment_number')
                ->lockForUpdate()
                ->get();

            // لو محدد installment_id معين، يتحط الأول في الطابور
            if (! empty($data['installment_id'])) {
                $installments = $installments
                    ->sortByDesc(fn ($i) => (int) ($i->id == $data['installment_id']))
                    ->values();
            }

            $createdPayments = [];
            $remainingToApply = $amount;

            foreach ($installments as $installment) {
                if ($remainingToApply <= 0) {
                    break;
                }

                $due = round((float) $installment->due_amount, 2);
                $paidSoFar = round((float) $installment->payments()->sum('amount'), 2);
                $installmentRemaining = max(0, round($due - $paidSoFar, 2));

                if ($installmentRemaining <= 0) {
                    continue;
                }

                $applyAmount = min($remainingToApply, $installmentRemaining);

                $payment = Payment::create([
                    'group_member_id' => $member->id,
                    'installment_id' => $installment->id,
                    'amount' => $applyAmount,
                    'payment_date' => $data['payment_date'] ?? now(),
                    'payment_method' => $data['payment_method'],
                    'transaction_id' => $data['transaction_id'] ?? null,
                    'receipt_image' => $data['receipt_image'] ?? null,
                    'notes' => $data['notes'] ?? null,
                    'received_by' => $data['received_by'] ?? auth()->id(),
                ]);

                $createdPayments[] = $payment;
                $remainingToApply = round($remainingToApply - $applyAmount, 2);

                $this->recalculateInstallment($installment);
            }

            // لو فضل مبلغ زيادة عن كل الأقساط المفتوحة (Overpayment أو
            // مفيش أقساط أصلًا)، بيتسجل كدفعة غير موزعة بدل ما يضيع.
            // ملحوظة: لازم عمود installment_id يكون nullable في الـ DB.
            if ($remainingToApply > 0) {
                $createdPayments[] = Payment::create([
                    'group_member_id' => $member->id,
                    'installment_id' => null,
                    'amount' => $remainingToApply,
                    'payment_date' => $data['payment_date'] ?? now(),
                    'payment_method' => $data['payment_method'],
                    'transaction_id' => $data['transaction_id'] ?? null,
                    'receipt_image' => $data['receipt_image'] ?? null,
                    'notes' => trim(($data['notes'] ?? '').' [unallocated overpayment]'),
                    'received_by' => $data['received_by'] ?? auth()->id(),
                ]);
            }

            $this->recalculateMember($member);

            return $createdPayments;
        });
    }

    /**
     * إلغاء دفعة (حذفها) وإعادة حساب كل حاجة اتأثرت بيها.
     *
     * عمدًا مفيش method اسمها updatePaymentAmount: تعديل مبلغ دفعة في
     * مكانها بيكسر الـ Audit Trail. لو المبلغ غلط، إلغيها واعمل واحدة
     * صح بدالها.
     */
    public function reversePayment(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $installment = $payment->installment;
            $member = $payment->groupMember;

            $payment->delete();

            if ($installment) {
                $this->recalculateInstallment($installment->fresh());
            }

            $this->recalculateMember($member->fresh());
        });
    }

    /**
     * إعادة حساب قسط واحد من الصفر بناءً على SUM(payments) بتاعته فقط.
     */
    public function recalculateInstallment(Installment $installment): void
    {
        $paid = round((float) $installment->payments()->sum('amount'), 2);
        $due = round((float) $installment->due_amount, 2);
        $remaining = max(0, round($due - $paid, 2));

        $status = match (true) {
            $due <= 0 => InstallmentStatus::PAID,
            $remaining <= 0 => InstallmentStatus::PAID,
            $paid > 0 => InstallmentStatus::PartiallyPaid,
            default => InstallmentStatus::PENDING,
        };

        $installment->forceFill([
            'paid_amount' => $paid,
            'remaining_amount' => $remaining,
            'status' => $status->value,
            'paid_at' => $status === InstallmentStatus::PAID
                ? ($installment->paid_at ?? now())
                : null,
        ])->save();
    }

    /**
     * إعادة حساب عضو الجروب بالكامل: كل أقساطه + total_paid +
     * last_payment_at، كلهم من payments مباشرة. استخدمها بعد أي تعديل
     * يمكن يأثر على الأرقام (زي تغيير الخصم مثلًا).
     */
    public function recalculateMember(GroupMember $member): void
    {
        foreach ($member->installments as $installment) {
            $this->recalculateInstallment($installment);
        }

        $totalPaid = round((float) $member->payments()->sum('amount'), 2);
        $lastPaymentAt = $member->payments()->max('payment_date');

        $member->forceFill([
            'total_paid' => $totalPaid,
            'last_payment_at' => $lastPaymentAt,
        ])->save();
    }

    /**
     * بناء جدول الأقساط لأول مرة وقت تسجيل الطالب في الجروب.
     *
     * بيعالج حالة الخصم 100% (net price = 0): بدل ما يسيب قسط "pending"
     * بقيمة صفر معلق للأبد، بيعمل قسط واحد بحالة "paid" فورًا - الطالب
     * متسوّى ماليًا من غير ما يظهر إنه لسه عليه حاجة.
     */
    public function generateInstallments(GroupMember $member, float $totalCost, int $installmentsCount): void
    {
        $totalCost = round($totalCost, 2);

        // حالة الخصم 100%
        if ($totalCost <= 0) {
            Installment::create([
                'group_member_id' => $member->id,
                'installment_number' => 1,
                'due_amount' => 0,
                'paid_amount' => 0,
                'remaining_amount' => 0,
                'due_date' => now(),
                'status' => InstallmentStatus::PAID->value,
                'paid_at' => now(),
            ]);

            return;
        }

        if ($installmentsCount > 1) {
            $installmentAmount = round($totalCost / $installmentsCount, 2);
            $lastInstallmentAmount = round($totalCost - ($installmentAmount * ($installmentsCount - 1)), 2);

            for ($i = 1; $i <= $installmentsCount; $i++) {
                $amount = $i === $installmentsCount ? $lastInstallmentAmount : $installmentAmount;
                $lectureNumber = 1 + ($i - 1) * 5; // كل قسط بيتأخر 5 محاضرات عن اللي قبله  

                Installment::create([
                    'group_member_id' => $member->id,
                    'installment_number' => $i,
                    'due_amount' => $amount,
                    'paid_amount' => 0,
                    'remaining_amount' => $amount,
                    'due_on_lecture_number' => $lectureNumber,
                    'status' => InstallmentStatus::PENDING->value,
                ]);
            }

            return;
        }

        // قسط واحد فقط
        Installment::create([
            'group_member_id' => $member->id,
            'installment_number' => 1,
            'due_amount' => $totalCost,
            'paid_amount' => 0,
            'remaining_amount' => $totalCost,
            'due_on_lecture_number' => 1,
            'status' => InstallmentStatus::PENDING->value,
        ]);
    }

    /**
     * ✅ جديد: بناء جدول الأقساط من جدول معدّل يدوياً من الـ UI.
     *
     * @param GroupMember $member
     * @param float $totalCost السعر النهائي (للتحقق فقط)
     * @param array $scheduleFormat:
     *   [
     *     ['installment_number' => 1, 'due_on_lecture_number' => 2, 'amount' => 1500],
     *     ['installment_number' => 2, 'due_on_lecture_number' => 8, 'amount' => 1000],
     *     ['installment_number' => 3, 'due_on_lecture_number' => 10, 'amount' => 500],
     *   ]
     */
    public function generateInstallmentsFromSchedule(
        GroupMember $member,
        float $totalCost,
        array $schedule
    ): void {
        $totalCost = round($totalCost, 2);

        // ✅ حالة الخصم 100
        if ($totalCost <= 0) {
            Installment::create([
                'group_member_id' => $member->id,
                'installment_number' => 1,
                'due_amount' => 0,
                'paid_amount' => 0,
                'remaining_amount' => 0,
                'due_on_lecture_number' => (int) ($schedule[0]['due_on_lecture_number'] ?? 1),
                'status' => InstallmentStatus::PAID->value,
                'paid_at' => now(),
            ]);

            return;
        }

        // ✅ التحقق من إن الـ schedule مش فاضي
        if (empty($schedule)) {
            throw new \RuntimeException('Cannot create installments: schedule is empty.');
        }

        // ✅ إنشاء كل قسط بناءً على البيانات المعدّلة
        foreach ($schedule as $index => $row) {
            $number = $index + 1;
            $amount = round((float) ($row['amount'] ?? 0), 2);
            $lectureNumber = (int) ($row['due_on_lecture_number'] ?? 0);

            // ✅ حماية: لو رقم المحاضرة مش صالح، نستخدم الـ default
            if ($lectureNumber < 1) {
                $lectureNumber = 1 + $index * 5;
            }

            Installment::create([
                'group_member_id' => $member->id,
                'installment_number' => $number,
                'due_amount' => $amount,
                'paid_amount' => 0,
                'remaining_amount' => $amount,
                'due_on_lecture_number' => $lectureNumber,
                'status' => InstallmentStatus::PENDING->value,
            ]);
        }
    }

    private function resolveLectureDate(int $groupId, int $lectureNumber): ?\Carbon\Carbon
    {
        $date = \App\Models\Lecture::where('group_id', $groupId)
            ->where('lecture_number', $lectureNumber)
            ->value('date');

        return $date ? \Carbon\Carbon::parse($date) : null;
    }
}
