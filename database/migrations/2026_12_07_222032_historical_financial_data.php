<?php

use App\Enums\TransactionType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. فحص أمان: التأكد من وجود العمود الجديد
        if (!Schema::hasColumn('payments', 'account_transaction_id')) {
            Log::error("⚠️ عمود account_transaction_id غير موجود في جدول payments. يرجى تشغيل migration الإضافة أولاً.");
            return;
        }

        $students = DB::table('students')->get();

        foreach ($students as $student) {
            // ضمان وجود حساب للطالب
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

            $payments = DB::table('payments')->whereIn('group_member_id', $groupMemberIds)->get();
            
            foreach ($payments as $payment) {
                // ⛔ القاعدة الأولى: لو الدفع غير مربوط بقسط، نتجاهله تماماً ولا نضيفه لحساب الطالب
                if (empty($payment->installment_id)) {
                    continue; 
                }

                $amount = (float) $payment->amount;
                $idempotencyBase = 'hist_pay_' . $payment->id;

                // منع التكرار في حال تشغيل الـ Migration أكثر من مرة
                if (DB::table('student_account_transactions')->where('idempotency_key', $idempotencyBase . '_credit')->exists()) {
                    continue;
                }

                // ✅ القاعدة الثانية: تسجيل حركتين متقابلتين (إيداع وسحب) بصافي صفر

                // 1. حركة الإيداع (Credit): تمثل دخول الفلوس للخزنة من الطالب
                $creditTxId = DB::table('student_account_transactions')->insertGetId([
                    'student_account_id' => $accountId,
                    'type'               => TransactionType::Deposit->value, // نوع مخصص يوضح أن هذا إيداع تاريخي
                    'direction'          => 'credit',
                    'amount'             => $amount,
                    'status'             => 'posted',
                    'payment_method'     => $payment->payment_method,
                    'reference_number'   => $payment->transaction_id,
                    'notes'              => 'إيداع تاريخي موجه لسداد القسط رقم ' . $payment->installment_id,
                    'posted_at'          => $payment->payment_date ?? now(),
                    'created_by'         => $payment->received_by ?? null,
                    'idempotency_key'    => $idempotencyBase . '_credit',
                    'created_at'         => $payment->created_at ?? now(),
                    'updated_at'         => now(),
                ]);

                // 2. حركة السحب (Debit): تمثل استخدام الفلوس لسداد القسط فوراً
                $debitTxId = DB::table('student_account_transactions')->insertGetId([
                    'student_account_id' => $accountId,
                    'type'               => TransactionType::InstallmentPayment->value,
                    'direction'          => 'debit',
                    'amount'             => $amount,
                    'status'             => 'posted',
                    'payment_method'     => $payment->payment_method,
                    'reference_number'   => 'INST-' . $payment->installment_id,
                    'notes'              => 'سداد تاريخي للقسط رقم ' . $payment->installment_id,
                    'posted_at'          => $payment->payment_date ?? now(),
                    'created_by'         => $payment->received_by ?? null,
                    'idempotency_key'    => $idempotencyBase . '_debit',
                    'created_at'         => $payment->created_at ?? now(),
                    'updated_at'         => now(),
                ]);

                // ربط جدول payments بحركة السداد (Debit) عشان لو احتجنا نعمل Reversal مستقبلاً، نعرف نرجع الحركة دي
                DB::table('payments')->where('id', $payment->id)->update([
                    'account_transaction_id' => $debitTxId
                ]);
            }

            // 3. إعادة حساب الرصيد النهائي (بما أن الإيداع والسحب متساويان، صافي التغيير سيكون صفراً، وهذا هو المطلوب)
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

            // شبكة أمان: لو في أي أخطاء سابقة خلّت الرصيد سالب، نصفره ونسجل تحذير
            if ($newBalance < 0) {
                Log::warning("⚠️ طالب رصيده بالسالب أثناء الترحيل التاريخي", [
                    'student_id'   => $student->id,
                    'student_name' => $student->name ?? 'Unknown',
                    'credits'      => $credit,
                    'debits'       => $debit,
                    'calculated_balance' => $newBalance
                ]);
                $newBalance = 0;
            }

            DB::table('student_accounts')->where('id', $accountId)->update([
                'balance'    => $newBalance,
                'updated_at' => now(),
            ]);
        }
        
        Log::info("✅ تم الانتهاء من ترحيل البيانات المالية التاريخية بنجاح (نظام الإيداع والسداد المباشر).");
    }

    public function down(): void
    {
        // تنظيف البيانات التي تم إنشاؤها بواسطة هذا الـ Migration فقط
        DB::table('student_account_transactions')->where('idempotency_key', 'like', 'hist_pay_%')->delete();
        
        // إعادة فصل الرابط في جدول payments
        DB::table('payments')->whereNotNull('account_transaction_id')->update(['account_transaction_id' => null]);
    }
};