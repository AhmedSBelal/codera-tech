<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // نتأكد أولاً أن عمود account_transaction_id موجود في جدول payments
        // (لو لسه مشغلتش الـ migration بتاعته، شغلها الأول)
        if (!Schema::hasColumn('payments', 'account_transaction_id')) {
            Log::error("⚠️ عمود account_transaction_id غير موجود في جدول payments. يرجى تشغيل migration الإضافة أولاً.");
            return;
        }

        $students = DB::table('students')->get();

        foreach ($students as $student) {
            // 1. ضمان وجود حساب للطالب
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

            // 2. معالجة المدفوعات القديمة (Payments)
            $payments = DB::table('payments')->whereIn('group_member_id', $groupMemberIds)->get();
            
            foreach ($payments as $payment) {
                // نستخدم payment_id كمفتاح فريد لمنع التكرار عند إعادة التشغيل
                $idempotencyKey = 'historical_payment_migration_' . $payment->id;
                
                if (DB::table('student_account_transactions')->where('idempotency_key', $idempotencyKey)->exists()) {
                    continue; // تم ترحيل هذه الدفعة مسبقاً
                }

                // تحديد نوع الحركة: لو فيها قسط فهي سداد (debit)، لو لأ فهي إيداع (credit)
                $isInstallmentPayment = !empty($payment->installment_id);
                $direction = $isInstallmentPayment ? 'debit' : 'credit';
                $type = $isInstallmentPayment ? 'installment_payment' : 'deposit';

                // إنشاء الحركة في الـ Ledger
                $transactionId = DB::table('student_account_transactions')->insertGetId([
                    'student_account_id' => $accountId,
                    'type'               => $type,
                    'direction'          => $direction,
                    'amount'             => $payment->amount,
                    'status'             => 'posted',
                    'payment_method'     => $payment->payment_method,
                    'reference_number'   => $payment->transaction_id,
                    'notes'              => $payment->notes ?: 'ترحيل بيانات تاريخية',
                    'posted_at'          => $payment->payment_date ?? now(),
                    'created_by'         => $payment->received_by ?? null,
                    'idempotency_key'    => $idempotencyKey,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);

                // 🔗 الربط السحري: تحديث جدول payments القديم ليشير إلى الحركة الجديدة
                DB::table('payments')->where('id', $payment->id)->update([
                    'account_transaction_id' => $transactionId
                ]);
            }

            // 3. إعادة حساب الرصيد النهائي بناءً على الحركات الجديدة فقط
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

            $newBalance = round($credit - $debit, 2);

            // تسجيل تحذير في اللوج لو في أرصدة سالبة قبل التصفير
            if ($newBalance < 0) {
                Log::warning("⚠️ طالب رصيده بالسالب أثناء الترحيل التاريخي", [
                    'student_id'   => $student->id,
                    'student_name' => $student->name ?? 'Unknown',
                    'credits'      => $credit,
                    'debits'       => $debit,
                    'calculated_balance' => $newBalance
                ]);
                $newBalance = 0; // تصفير آمن للحسابات السالبة غير المبررة
            }

            DB::table('student_accounts')->where('id', $accountId)->update([
                'balance'    => $newBalance,
                'updated_at' => now(),
            ]);
        }
        
        Log::info("✅ تم الانتهاء من ترحيل البيانات المالية التاريخية بنجاح.");
    }

    public function down(): void
    {
        // تنظيف البيانات التي تم إنشاؤها بواسطة هذا الـ Migration فقط
        DB::table('student_account_transactions')->where('idempotency_key', 'like', 'historical_payment_migration_%')->delete();
        
        // إعادة فصل الرابط في جدول payments
        DB::table('payments')->where('account_transaction_id', '!=', null)->update(['account_transaction_id' => null]);
    }
};