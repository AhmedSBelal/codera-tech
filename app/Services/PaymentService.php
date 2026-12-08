<?php

namespace App\Services;

use App\Enums\InstallmentStatus;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Payment;
use App\Models\StudentAccountTransaction;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function reversePayment(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            if ($payment->status === 'reversed') {
                throw new \Exception('هذه الدفعة ملغية بالفعل.');
            }

            // ✅ الإصلاح الجذري: نستخدم الرابط المباشر لعكس حركة المحفظة بدقة متناهية
            if ($payment->account_transaction_id) {
                $transaction = StudentAccountTransaction::find($payment->account_transaction_id);

                if ($transaction && $transaction->status !== 'reversed') {
                    // دالة reverseTransaction الموجودة في Model StudentAccount 
                    // ستقوم بخصم/إضافة الرصيد وإنشاء قيد عكسي (Reversal) تلقائياً وبأمان
                    $payment->groupMember->student->account->reverseTransaction($transaction);
                }
            }

            // تحديث حالة الدفعة نفسها
            $payment->update([
                'status' => 'reversed',
                'reversed_by' => auth()->id(),
                'reversed_at' => now(),
            ]);

            if ($payment->installment) {
                $this->recalculateInstallment($payment->installment->fresh());
            }

            $this->recalculateMember($payment->groupMember->fresh());
        });
    }

    public function recalculateInstallment(Installment $installment): void
    {
        // ✅ التعديل: بنجمع بس الدفعات اللي حالتها مش reversed
        $paid = round((float) $installment->payments()->where('status', '!=', 'reversed')->sum('amount'), 2);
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

    public function recalculateMember(GroupMember $member): void
    {
        foreach ($member->installments as $installment) {
            $this->recalculateInstallment($installment);
        }

        // ✅ التعديل: بنجمع بس الدفعات اللي حالتها مش reversed
        $totalPaid = round((float) $member->payments()->where('status', '!=', 'reversed')->sum('amount'), 2);
        $lastPaymentAt = $member->payments()->where('status', '!=', 'reversed')->max('payment_date');

        $member->forceFill([
            'total_paid' => $totalPaid,
            'last_payment_at' => $lastPaymentAt,
        ])->save();
    }

    public function generateInstallments(GroupMember $member, float $totalCost, int $installmentsCount): void
    {
        $totalCost = round($totalCost, 2);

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
                $lectureNumber = 1 + ($i - 1) * 5;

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

    public function generateInstallmentsFromSchedule(GroupMember $member, float $totalCost, array $schedule): void
    {
        $totalCost = round($totalCost, 2);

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

        if (empty($schedule)) {
            throw new \RuntimeException('Cannot create installments: schedule is empty.');
        }

        foreach ($schedule as $index => $row) {
            $number = $index + 1;
            $amount = round((float) ($row['amount'] ?? 0), 2);
            $lectureNumber = (int) ($row['due_on_lecture_number'] ?? 0);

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

    public function payInstallmentFromWallet(Installment $installment, float $amount, array $data): Payment
    {
        $amount = round($amount, 2);

        return DB::transaction(function () use ($installment, $amount, $data) {
            $installment = Installment::whereKey($installment->id)->lockForUpdate()->first();
            $member = $installment->groupMember;
            $student = $member->student;
            $account = $student->account()->lockForUpdate()->firstOrCreate([], ['balance' => 0]);

            // 2. استخدام دالة debit الموحدة والآمنة من الـ Model
            // هذه الدالة تقوم تلقائياً بـ:
            // أ) التحقق من كفاية الرصيد (ترمي Exception لو الرصيد غير كافٍ)
            // ب) إنشاء حركة الخصم (Transaction Record)
            // ج) خصم المبلغ من الرصيد (Decrement Balance)
            $transaction = $account->debit($amount, [
                'type'           => \App\Enums\TransactionType::InstallmentPayment->value,
                'payment_method' => \App\Enums\PaymentMethod::StudentWallet->value,
                'notes'          => $data['notes'] ?? 'سداد قسط من المحفظة',
                'created_by'     => auth()->id(),
                'posted_at'      => $data['payment_date'] ?? now(),
            ]);

            $payment = Payment::create([
                'group_member_id' => $member->id,
                'installment_id' => $installment->id,
                'account_transaction_id' => $transaction->id,
                'amount' => $amount,
                'payment_date' => $data['payment_date'] ?? now(),
                'payment_method' => \App\Enums\PaymentMethod::StudentWallet->value,
                'notes' => $data['notes'] ?? null,
                'received_by' => auth()->id(),
                'status' => 'completed',
            ]);

            $this->recalculateInstallment($installment);
            $this->recalculateMember($member);

            return $payment;
        });
    }
}
