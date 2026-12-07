<?php

namespace App\Services;

use App\Enums\InstallmentStatus;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function recordPayment(GroupMember $member, array $data): array
    {
        $amount = round((float) $data['amount'], 2);

        if ($amount <= 0) {
            throw new \InvalidArgumentException('Payment amount must be greater than zero.');
        }

        return DB::transaction(function () use ($member, $data, $amount) {
            $member = GroupMember::whereKey($member->id)->lockForUpdate()->first();

            $installments = $member->installments()
                ->orderBy('installment_number')
                ->lockForUpdate()
                ->get();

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
                // ✅ التعديل: بنجمع بس الدفعات الشغالة
                $paidSoFar = round((float) $installment->payments()->where('status', '!=', 'reversed')->sum('amount'), 2);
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
                    'status' => 'completed', // ✅ تأكيد الحالة
                ]);

                $createdPayments[] = $payment;
                $remainingToApply = round($remainingToApply - $applyAmount, 2);

                $this->recalculateInstallment($installment);
            }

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
                    'status' => 'completed',
                ]);
            }

            $this->recalculateMember($member);

            return $createdPayments;
        });
    }

    public function reversePayment(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            // ✅ التعديل: منع التراجع لو الدفعة ملغية أصلاً
            if ($payment->status === 'reversed') {
                throw new \Exception('هذه الدفعة ملغية بالفعل.');
            }

            $installment = $payment->installment;
            $member = $payment->groupMember;

            // ✅ التعديل: إرجاع الفلوس للمحفظة فقط لو كانت الدفعة من المحفظة
            $paymentMethod = $payment->payment_method instanceof \App\Enums\PaymentMethod
                ? $payment->payment_method->value
                : $payment->payment_method;

            if (in_array($paymentMethod, ['wallet', 'student_wallet'])) {
                $student = $member->student;
                $account = $student->account()->lockForUpdate()->first();
                
                if ($account) {
                    $account->increment('balance', $payment->amount);
                    
                    $account->transactions()->create([
                        'type' => \App\Enums\TransactionType::Reversal->value,
                        'direction' => \App\Enums\TransactionDirection::Credit->value,
                        'amount' => $payment->amount,
                        'status' => \App\Enums\TransactionStatus::Posted->value,
                        'payment_method' => \App\Enums\PaymentMethod::StudentWallet->value,
                        'notes' => 'إلغاء سداد قسط (استرداد للمحفظة)',
                        'created_by' => auth()->id(),
                        'posted_at' => now(),
                    ]);
                }
            }

            // ✅ تغيير حالة الدفعة وتسجيل مين عمل التراجع
            $payment->update([
                'status' => 'reversed',
                'reversed_by' => auth()->id(),
                'reversed_at' => now(),
            ]);

            if ($installment) {
                $this->recalculateInstallment($installment->fresh());
            }

            $this->recalculateMember($member->fresh());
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
            $account = $student->account()->lockForUpdate()->first();

            if (!$account) {
                throw new \Exception('لا يوجد حساب محفظة لهذا الطالب.');
            }

            if ($account->balance < $amount) {
                throw new \Exception('رصيد المحفظة غير كافٍ.');
            }

            $account->decrement('balance', $amount);

            $transaction = $account->transactions()->create([
                'type' => \App\Enums\TransactionType::InstallmentPayment->value,
                'direction' => \App\Enums\TransactionDirection::Debit->value,
                'amount' => $amount,
                'status' => \App\Enums\TransactionStatus::Posted->value,
                'payment_method' => \App\Enums\PaymentMethod::StudentWallet->value,
                'notes' => $data['notes'] ?? 'سداد قسط من المحفظة',
                'created_by' => auth()->id(),
                'posted_at' => $data['payment_date'] ?? now(),
            ]);

            $payment = Payment::create([
                'group_member_id' => $member->id,
                'installment_id' => $installment->id,
                'amount' => $amount,
                'payment_date' => $data['payment_date'] ?? now(),
                'payment_method' => \App\Enums\PaymentMethod::StudentWallet->value,
                'notes' => $data['notes'] ?? null,
                'received_by' => auth()->id(),
                'status' => 'completed',
            ]);

            \App\Models\InstallmentPayment::create([
                'account_transaction_id' => $transaction->id,
                'installment_id' => $installment->id,
                'amount' => $amount,
            ]);

            $this->recalculateInstallment($installment);
            $this->recalculateMember($member);

            return $payment;
        });
    }
}