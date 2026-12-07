<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    public function up(): void
    {
        $students = DB::table('students')->get();

        foreach ($students as $student) {
            $accountId = DB::table('student_accounts')->where('student_id', $student->id)->value('id');
            if (!$accountId) {
                $accountId = DB::table('student_accounts')->insertGetId([
                    'student_id' => $student->id,
                    'balance'    => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $groupMemberIds = DB::table('group_members')->where('student_id', $student->id)->pluck('id');
            if ($groupMemberIds->isEmpty()) continue;

            // أ) ترحيل المدفوعات (Credits)
            $payments = DB::table('payments')->whereIn('group_member_id', $groupMemberIds)->get();
            foreach ($payments as $payment) {
                $idempotencyKey = 'historical_payment_' . $payment->id;
                if (DB::table('student_account_transactions')->where('idempotency_key', $idempotencyKey)->exists()) continue;

                $transactionId = DB::table('student_account_transactions')->insertGetId([
                    'student_account_id' => $accountId,
                    'type'               => 'deposit',
                    'direction'          => 'credit',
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

                if (!empty($payment->installment_id)) {
                    if (!DB::table('installment_payments')->where('account_transaction_id', $transactionId)->exists()) {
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

            // ب) ترحيل الأقساط المسددة (Debits)
            $installments = DB::table('installments')->whereIn('group_member_id', $groupMemberIds)->where('paid_amount', '>', 0)->get();
            foreach ($installments as $installment) {
                $idempotencyKey = 'historical_installment_debit_' . $installment->id;
                if (DB::table('student_account_transactions')->where('idempotency_key', $idempotencyKey)->exists()) continue;

                DB::table('student_account_transactions')->insert([
                    'student_account_id' => $accountId,
                    'type'               => 'installment_payment',
                    'direction'          => 'debit',
                    'amount'             => $installment->paid_amount,
                    'status'             => 'posted',
                    'payment_method'     => 'system',
                    'reference_number'   => 'INST-' . $installment->id,
                    'notes'              => 'تسوية دفع القسط رقم ' . $installment->installment_number,
                    'posted_at'          => $installment->paid_at ?? $installment->updated_at ?? now(),
                    'idempotency_key'    => $idempotencyKey,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);
            }

            // ج) إعادة حساب الرصيد
            $credit = DB::table('student_account_transactions')->where('student_account_id', $accountId)->where('status', 'posted')->where('direction', 'credit')->sum('amount');
            $debit = DB::table('student_account_transactions')->where('student_account_id', $accountId)->where('status', 'posted')->where('direction', 'debit')->sum('amount');

            $newBalance = $credit - $debit;

            // تسجيل الطلاب اللي رصيدهم بالسالب في اللوج قبل ما نصفره
            if ($newBalance < 0) {
                Log::warning("⚠️ طالب رصيده بالسالب أثناء الترحيل", [
                    'student_id'   => $student->id,
                    'student_name' => $student->name,
                    'credits'      => $credit,
                    'debits'       => $debit,
                    'balance'      => $newBalance
                ]);
                $newBalance = 0; // تصفير الحساب
            }

            DB::table('student_accounts')->where('id', $accountId)->update([
                'balance'    => $newBalance,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('student_account_transactions')->where('idempotency_key', 'like', 'historical_%')->delete();
    }
};