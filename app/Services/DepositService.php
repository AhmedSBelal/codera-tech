<?php

namespace App\Services;

use App\Models\Student;
use App\Models\StudentAccount;
use App\Models\StudentAccountTransaction;
use App\Enums\TransactionType;
use Illuminate\Support\Facades\DB;

class DepositService
{
    public function __construct(private StudentAccountService $accountService) {}

    /**
     * إيداع مبلغ في حساب الطالب
     */
    public function deposit(Student $student, array $data): StudentAccountTransaction
    {
        return DB::transaction(function () use ($student, $data) {
            $account = $this->accountService->getOrCreate($student);

            return $account->credit($data['amount'], [
                'type' => TransactionType::Deposit->value,
                'payment_method' => $data['payment_method'] ?? null,
                'reference_number' => $data['reference_number'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);
        });
    }
}