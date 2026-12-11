<?php

namespace App\Services;

use App\Enums\GroupMemberStatus;
use App\Enums\InstallmentStatus;
use App\Enums\PaymentMethod;
use App\Enums\TransactionType;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Payment;
use App\Models\StudentAccountTransaction;
use DomainException;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * عكس دفعة: الحركة في المحفظة بتتعكس بقيد Reversal، والدفعة بتتعلم reversed،
     * والقسط والعضو بيتعاد حسابهم.
     *
     * ممنوع على عضوية اتنقلت: المدفوع فيها اتحسب carried_credit في العضوية
     * الجديدة، وعكسه هنا هيخلي الأرقام هناك غلط. التصحيح يتعمل على العضوية الجديدة.
     */
    public function reversePayment(Payment $payment): void
    {
        DB::transaction(function () use ($payment) {
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($payment->status === 'reversed') {
                throw new DomainException('هذه الدفعة ملغية بالفعل.');
            }

            if ($payment->groupMember?->status === GroupMemberStatus::Transferred) {
                throw new DomainException(__('dashboard.groups.members.transfer.errors.reverse_on_transferred'));
            }

            if ($payment->account_transaction_id) {
                $transaction = StudentAccountTransaction::find($payment->account_transaction_id);

                if ($transaction && $this->enumValue($transaction->status) !== 'reversed') {
                    $payment->groupMember->student->account->reverseTransaction($transaction);
                }
            }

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

    /**
     * remaining = due − paid − transferred
     *
     * - القسط اللي اتنقل جزء منه وخلص: TRANSFERRED (مش PAID ومش PENDING).
     * - القسط المتأخر اللي ما اتدفعش منه حاجة بيفضل OVERDUE
     *   (قبل كده كان بيرجع PENDING بعد أي recalculate).
     */
    public function recalculateInstallment(Installment $installment): void
    {
        $paid = round((float) $installment->payments()->where('status', '!=', 'reversed')->sum('amount'), 2);
        $due = round((float) $installment->due_amount, 2);
        $transferred = round((float) $installment->transferred_amount, 2);
        $remaining = max(0, round($due - $paid - $transferred, 2));

        $status = match (true) {
            $transferred > 0 && $remaining <= 0 => InstallmentStatus::TRANSFERRED,
            $due <= 0, $remaining <= 0 => InstallmentStatus::PAID,
            $paid > 0 => InstallmentStatus::PartiallyPaid,
            $installment->status === InstallmentStatus::OVERDUE => InstallmentStatus::OVERDUE,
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
        foreach ($member->installments()->get() as $installment) {
            $this->recalculateInstallment($installment);
        }

        $active = $member->payments()->where('status', '!=', 'reversed');

        $member->forceFill([
            'total_paid' => round((float) (clone $active)->sum('amount'), 2),
            'last_payment_at' => (clone $active)->max('payment_date'),
        ])->save();
    }

    /**
     * @deprecated استخدم generateInstallmentsFromSchedule().
     */
    public function generateInstallments(GroupMember $member, float $totalCost, int $installmentsCount): void
    {
        $totalCost = round($totalCost, 2);

        if ($totalCost <= 0) {
            $this->createFreeInstallment($member, 1);

            return;
        }

        $schedule = [];
        $base = round($totalCost / max(1, $installmentsCount), 2);

        for ($i = 1; $i <= max(1, $installmentsCount); $i++) {
            $schedule[] = [
                'amount' => $i === $installmentsCount ? round($totalCost - $base * ($installmentsCount - 1), 2) : $base,
                'due_on_lecture_number' => 1 + ($i - 1) * 5,
            ];
        }

        $this->generateInstallmentsFromSchedule($member, $totalCost, $schedule);
    }

    public function generateInstallmentsFromSchedule(GroupMember $member, float $totalCost, array $schedule): void
    {
        $totalCost = round($totalCost, 2);

        if ($totalCost <= 0) {
            $this->createFreeInstallment($member, (int) ($schedule[0]['due_on_lecture_number'] ?? 1));

            return;
        }

        if (empty($schedule)) {
            throw new \RuntimeException('Cannot create installments: schedule is empty.');
        }

        $sum = round(array_sum(array_map(fn ($r) => (float) ($r['amount'] ?? 0), $schedule)), 2);
        if (abs($sum - $totalCost) > 0.01) {
            throw new \RuntimeException("Installments sum ({$sum}) does not match total cost ({$totalCost}).");
        }

        foreach (array_values($schedule) as $index => $row) {
            $amount = round((float) ($row['amount'] ?? 0), 2);
            $lectureNumber = (int) ($row['due_on_lecture_number'] ?? 0);

            if ($lectureNumber < 1) {
                $lectureNumber = 1 + $index * 5;
            }

            Installment::create([
                'group_member_id' => $member->id,
                'installment_number' => $index + 1,
                'due_amount' => $amount,
                'paid_amount' => 0,
                'remaining_amount' => $amount,
                'transferred_amount' => 0,
                'due_on_lecture_number' => $lectureNumber,
                'status' => InstallmentStatus::PENDING->value,
            ]);
        }
    }

    public function payInstallmentFromWallet(Installment $installment, float $amount, array $data): Payment
    {
        $amount = round($amount, 2);

        return DB::transaction(function () use ($installment, $amount, $data) {
            $installment = Installment::whereKey($installment->id)->lockForUpdate()->firstOrFail();
            $member = $installment->groupMember;

            // الحماية هنا مش في الـ controller بس، لأن فيه أكتر من مدخل
            // (InstallmentController::addPayment و PaymentController::store).
            if ($member->status === GroupMemberStatus::Transferred || $installment->isTransferred()) {
                throw new DomainException(__('dashboard.groups.members.transfer.errors.installment_transferred'));
            }

            if ($amount <= 0) {
                throw new DomainException(__('dashboard.installment.controller.invalid_amount'));
            }

            if ($amount - (float) $installment->remaining_amount > 0.001) {
                throw new DomainException(__('dashboard.installment.controller.amount_exceeds_limit', [
                    'max' => number_format((float) $installment->remaining_amount, 2),
                ]));
            }

            $account = $member->student->account()->lockForUpdate()->firstOrCreate([], ['balance' => 0]);

            $transaction = $account->debit($amount, [
                'type' => TransactionType::InstallmentPayment->value,
                'payment_method' => PaymentMethod::StudentWallet->value,
                'notes' => $data['notes'] ?? 'سداد قسط من المحفظة',
                'created_by' => auth()->id(),
                'posted_at' => $data['payment_date'] ?? now(),
            ]);

            $payment = Payment::create([
                'group_member_id' => $member->id,
                'installment_id' => $installment->id,
                'account_transaction_id' => $transaction->id,
                'amount' => $amount,
                'payment_date' => $data['payment_date'] ?? now(),
                'payment_method' => PaymentMethod::StudentWallet->value,
                'notes' => $data['notes'] ?? null,
                'received_by' => auth()->id(),
                'status' => 'completed',
            ]);

            $this->recalculateInstallment($installment);
            $this->recalculateMember($member);

            return $payment;
        });
    }

    private function createFreeInstallment(GroupMember $member, int $lectureNumber): void
    {
        Installment::create([
            'group_member_id' => $member->id,
            'installment_number' => 1,
            'due_amount' => 0,
            'paid_amount' => 0,
            'remaining_amount' => 0,
            'transferred_amount' => 0,
            'due_on_lecture_number' => max(1, $lectureNumber),
            'status' => InstallmentStatus::PAID->value,
            'paid_at' => now(),
        ]);
    }

    private function enumValue(mixed $value): mixed
    {
        return $value instanceof \BackedEnum ? $value->value : $value;
    }
}