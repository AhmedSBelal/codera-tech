<?php

namespace App\Services;

use App\Models\Installment;
use App\Models\InstallmentPayment;
use App\Models\Student;
use App\Models\StudentAccount;
use App\Models\StudentAccountTransaction;
use App\Enums\TransactionType;
use Illuminate\Support\Facades\DB;

class InstallmentPaymentService
{
    public function __construct(private StudentAccountService $accountService) {}

    /**
     * سداد قسط من رصيد الطالب
     */
    public function payInstallment(Student $student, Installment $installment, ?float $amount = null): StudentAccountTransaction
    {
        return DB::transaction(function () use ($student, $installment, $amount) {
            $account = $this->accountService->getOrCreate($student);
            $account->lockForUpdate();

            $amountToPay = $amount ?? $installment->remaining_amount;

            // التحقق من الرصيد
            if ($account->balance < $amountToPay) {
                throw new \RuntimeException('رصيد الحساب غير كافٍ');
            }

            // التحقق من حالة القسط
            if ($installment->isPaid()) {
                throw new \RuntimeException('القسط مدفوع بالكامل');
            }

            // 1. خصم من الحساب
            $transaction = $account->debit($amountToPay, [
                'type' => TransactionType::InstallmentPayment->value,
                'notes' => 'سداد قسط #' . $installment->installment_number,
                'created_by' => auth()->id(),
            ]);

            // 2. ربط الحركة بالقسط
            InstallmentPayment::create([
                'account_transaction_id' => $transaction->id,
                'installment_id' => $installment->id,
                'amount' => $amountToPay,
            ]);

            // 3. تحديث حالة القسط
            $installment->registerPayment($amountToPay);

            return $transaction;
        });
    }

    /**
     * سداد عدة أقساط من حركة واحدة
     */
    public function payMultipleInstallments(Student $student, array $installmentsData): StudentAccountTransaction
    {
        return DB::transaction(function () use ($student, $installmentsData) {
            $account = $this->accountService->getOrCreate($student);
            $account->lockForUpdate();

            $totalAmount = collect($installmentsData)->sum('amount');

            if ($account->balance < $totalAmount) {
                throw new \RuntimeException('رصيد الحساب غير كافٍ');
            }

            // خصم واحد من الحساب
            $transaction = $account->debit($totalAmount, [
                'type' => TransactionType::InstallmentPayment->value,
                'notes' => 'سداد ' . count($installmentsData) . ' أقساط',
                'created_by' => auth()->id(),
            ]);

            // ربط بكل قسط
            foreach ($installmentsData as $data) {
                $installment = Installment::findOrFail($data['installment_id']);
                
                InstallmentPayment::create([
                    'account_transaction_id' => $transaction->id,
                    'installment_id' => $installment->id,
                    'amount' => $data['amount'],
                ]);

                $installment->registerPayment($data['amount']);
            }

            return $transaction;
        });
    }
}