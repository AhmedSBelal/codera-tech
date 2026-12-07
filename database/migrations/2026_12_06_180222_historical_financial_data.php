<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ⚠️ على Staging الأول — خد backup قبل أي تشغيل على production

        $students = DB::table('students')->select('id')->get();

        foreach ($students as $student) {
            // 1) حساب الطالب — idempotent
            $accountId = DB::table('student_accounts')
                ->where('student_id', $student->id)
                ->value('id');

            if (!$accountId) {
                $accountId = DB::table('student_accounts')->insertGetId([
                    'student_id' => $student->id,
                    'balance'    => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // 2) كل المدفوعات المرتبطة بالطالب
            $payments = DB::table('payments')
                ->whereIn('group_member_id', function ($q) use ($student) {
                    $q->select('id')->from('group_members')
                      ->where('student_id', $student->id);
                })
                ->get();

            // 3) ترحيل كل دفعة كـ DEPOSIT — idempotent
            foreach ($payments as $payment) {
                $idempotencyKey = 'historical_payment_' . $payment->id;

                // هل اترحّلت قبل كده؟
                $transactionId = DB::table('student_account_transactions')
                    ->where('idempotency_key', $idempotencyKey)
                    ->value('id');

                if (!$transactionId) {
                    $transactionId = DB::table('student_account_transactions')->insertGetId([
                        'student_account_id' => $accountId,
                        'type'               => 'deposit',          // lowercase
                        'direction'          => 'credit',           // lowercase
                        'amount'             => $payment->amount,
                        'status'             => 'posted',
                        'payment_method'     => $payment->payment_method,
                        'reference_number'   => $payment->transaction_id,
                        'notes'              => $payment->notes,
                        'posted_at'          => $payment->payment_date ?? now(),
                        'created_by'         => $payment->received_by ?? null,
                        'idempotency_key'    => $idempotencyKey,
                        'created_at'         => now(),
                        'updated_at'         => now(),
                    ]);
                }

                // 4) ربط بالقسط — idempotent (transaction واحد ما يتربطش بنفس القسط مرتين)
                if (!empty($payment->installment_id)) {
                    $linkExists = DB::table('installment_payments')
                        ->where('account_transaction_id', $transactionId)
                        ->where('installment_id', $payment->installment_id)
                        ->exists();

                    if (!$linkExists) {
                        DB::table('installment_payments')->insert([
                            'account_transaction_id' => $transactionId,
                            'installment_id'         => $payment->installment_id,
                            'amount'                 => $payment->amount,
                            'created_at'             => now(),
                            'updated_at'             => now(),
                        ]);
                    }
                }
            }

            // 5) إعادة حساب الرصيد من الحركات — المصدر الوحيد للحقيقة
            $this->recalculateBalance($accountId);
        }
    }

    /**
     * الرصيد = مجموع CREDIT - مجموع DEBIT (للحركات الـ posted فقط)
     */
    private function recalculateBalance(int $accountId): void
    {
        $credit = DB::table('student_account_transactions')
            ->where('student_account_id', $accountId)
            ->where('status', 'posted')
            ->where('direction', 'credit')
            ->sum('amount');

        $debit = DB::table('student_account_transactions')
            ->where('student_account_id', $accountId)
            ->where('status', 'posted')
            ->where('direction', 'debit')
            ->sum('amount');

        DB::table('student_accounts')
            ->where('id', $accountId)
            ->update([
                'balance'    => $credit - $debit,
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // امسح الحركات اللي الـ migration ده عملها فقط
        $transactionIds = DB::table('student_account_transactions')
            ->where('idempotency_key', 'like', 'historical_%')
            ->pluck('id');

        DB::table('installment_payments')
            ->whereIn('account_transaction_id', $transactionIds)
            ->delete();

        DB::table('student_account_transactions')
            ->whereIn('id', $transactionIds)
            ->delete();

        // امسح الحسابات اللي ملهاش حركات
        DB::table('student_accounts')
            ->whereNotIn('id', function ($q) {
                $q->select('student_account_id')->from('student_account_transactions');
            })
            ->delete();
    }
};