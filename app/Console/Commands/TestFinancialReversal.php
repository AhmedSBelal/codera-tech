<?php

namespace App\Console\Commands;

use App\Models\Student;
use App\Models\StudentAccount;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Group;
use App\Services\PaymentService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TestFinancialReversal extends Command
{
    protected $signature = 'test:financial-reversal';
    protected $description = 'اختبار سيناريو السلامة المالي: إيداع -> سداد -> إلغاء';

    public function __construct(protected PaymentService $paymentService)
    {
        parent::__construct();
    }

    public function handle()
    {
        $this->info('🚀 بدء اختبار السلامة المالي...');

        DB::beginTransaction();
        try {
            // 1. إنشاء طالب تجريبي
            $student = Student::create([
                'name' => 'Test Student Reversal', 
                'email' => 'test-reversal-' . time() . '@test.com', 
                'phone' => '000000000'
            ]);
            $this->info('✅ تم إنشاء طالب تجريبي (ID: ' . $student->id . ')');

            // ✅ التصحيح الحاسم: إنشاء أو جلب الحساب المالي للطالب بشكل صريح
            $account = StudentAccount::firstOrCreate(
                ['student_id' => $student->id],
                ['balance' => 0]
            );

            // 2. إيداع 1000 جنيه
            $account->credit(1000, [
                'type' => 'deposit',
                'direction' => 'credit',
                'notes' => 'Test Deposit',
                'created_by' => 1, // افترضنا وجود مستخدم Admin رقم 1
            ]);
            $this->info('💰 تم إيداع 1000 جنيه. الرصيد الحالي: ' . $account->fresh()->balance);

            // 3. إنشاء عضوية وقسط تجريبي (محاكاة)
            // نستخدم أول Group متاح في قاعدة البيانات لتجنب أخطاء Foreign Key
            $groupId = Group::value('id') ?? 1; 
            
            $member = GroupMember::create([
                'student_id' => $student->id, 
                'group_id' => $groupId, 
                'total_cost' => 1000,
                'status' => 'active',
                'joined_at' => now()
            ]);
            
            $installment = Installment::create([
                'group_member_id' => $member->id,
                'installment_number' => 1,
                'due_amount' => 1000,
                'paid_amount' => 0,
                'remaining_amount' => 1000,
                'status' => 'pending',
            ]);
            $this->info('📅 تم إنشاء قسط تجريبي بقيمة 1000 جنيه');

            // 4. سداد 300 جنيه من المحفظة
            $payment = $this->paymentService->payInstallmentFromWallet($installment, 300, [
                'payment_date' => now(),
                'notes' => 'Test Payment',
            ]);
            $this->info('💳 تم سداد 300 جنيه. الرصيد الحالي: ' . $account->fresh()->balance);

            // 5. إلغاء السداد (Reversal)
            $this->paymentService->reversePayment($payment);
            $this->info('↩️ تم إلغاء الدفعة (Reversal).');

            // 6. التحقق من النتائج (Assertions)
            $finalBalance = $account->fresh()->balance;
            $ledgerCount = $account->transactions()->count();
            $reversedCount = $account->transactions()->where('status', 'reversed')->count();

            $this->newLine();
            $this->info('📊 نتائج الاختبار:');
            $this->table(
                ['الفحص', 'النتيجة المتوقعة', 'النتيجة الفعلية', 'الحالة'],
                [
                    ['الرصيد النهائي', '1000', $finalBalance, $finalBalance == 1000 ? '✅ ناجح' : '❌ فاشل'],
                    ['عدد حركات الـ Ledger', '3', $ledgerCount, $ledgerCount == 3 ? '✅ ناجح' : '❌ فاشل'],
                    ['عدد الحركات الملغاة', '1', $reversedCount, $reversedCount == 1 ? '✅ ناجح' : '❌ فاشل'],
                ]
            );

            if ($finalBalance == 1000 && $ledgerCount == 3 && $reversedCount == 1) {
                $this->info('🎉 تهانينا! نظام الـ Reversal يعمل بنسبة 100% وبأمان تام.');
            } else {
                $this->error('⚠️ هناك خلل في توازن النظام، يرجى مراجعة الـ Logs.');
            }

        } catch (\Exception $e) {
            $this->error('❌ حدث خطأ أثناء الاختبار: ' . $e->getMessage());
            // إلغاء التعليق عن السطر التالي إذا أردت رؤية تتبع الخطأ بالتفصيل
            // $this->error($e->getTraceAsString()); 
        } finally {
            // التراجع عن كل شيء للحفاظ على نظافة قاعدة البيانات
            DB::rollBack();
            $this->info('🧹 تم التراجع عن بيانات الاختبار (Rollback) للحفاظ على نظافة قاعدة البيانات.');
        }

        return Command::SUCCESS;
    }
}