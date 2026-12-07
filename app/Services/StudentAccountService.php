<?php

namespace App\Services;

use App\Models\Student;
use App\Models\StudentAccount;
use Illuminate\Support\Facades\DB;

class StudentAccountService
{
    /**
     * إنشاء حساب للطالب (لو مش موجود)
     */
    public function getOrCreate(Student $student): StudentAccount
    {
        return $student->account ?? StudentAccount::create([
            'student_id' => $student->id,
            'balance' => 0,
        ]);
    }

    /**
     * reconciliation — تصحيح الأرصدة
     */
    public function reconcileAll(): array
    {
        $results = [];
        
        foreach (StudentAccount::all() as $account) {
            $isCorrect = $account->isBalanceCorrect();
            
            if (! $isCorrect) {
                $account->reconcileBalance();
            }
            
            $results[] = [
                'student_id' => $account->student_id,
                'student_name' => $account->student->name,
                'stored_balance' => $account->balance,
                'is_correct' => $isCorrect,
            ];
        }
        
        return $results;
    }
}