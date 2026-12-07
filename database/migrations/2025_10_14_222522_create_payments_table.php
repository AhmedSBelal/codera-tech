<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;



/**
 * =========================================================================================
 * 📌 جدول المدفوعات (Payments / Installments Settlement)
 * =========================================================================================
 * 
 * 🎯 الدور الأساسي في النظام الجديد:
 * هذا الجدول مخصص لتسجيل "عمليات سداد الأقساط" فقط. 
 * بناءً على اللوجيك الجديد (نظام المحفظة)، الطالب لا يدفع كاش أو فيزا مباشرة للقسط.
 * دورة الفلوس بقت كالتالي:
 * 1. الطالب يدفع كاش/فيزا (يتم تسجيلها كـ Credit في `student_account_transactions`).
 * 2. الطالب يسدد القسط (يتم خصم المبلغ من المحفظة وتسجيله هنا في `payments`).
 * 
 * ⚠️ هام جداً (فصل المسؤوليات):
 * - جدول `payments` (هذا الجدول): يسجل "سداد الأقساط" (طريقة الدفع دايماً `wallet`).
 * - جدول `student_account_transactions`: يسجل "الإيداعات الكاش/الفيزا" و"الخصومات" و"الاسترداد".
 * - جدول `expenses`: للمصاريف (كهرباء، نت...).
 * - جدول `instructor_payments`: لمرتبات المدربين.
 * - جدول `other_incomes`: لإيرادات تأجير القاعات والشراكات.
 * 
 * 💡 أمثلة للاستخدام:
 * 
 * 1️⃣ سيناريو الإيداع (خارج هذا الجدول):
 * - الطالب دفع 1000 جنيه كاش للكاشير.
 * - يتم تسجيلها في `student_account_transactions` (Credit) لزيادة رصيد المحفظة.
 * 
 * 2️⃣ سيناريو سداد القسط من المحفظة (داخل هذا الجدول):
 * - الطالب طلب سداد قسط 300 جنيه من رصيده.
 * - يتم إنشاء سجل هنا: amount = 300, payment_method = 'wallet'.
 * - يتم خصم 300 من `student_accounts` (عبر `student_account_transactions` Debit).
 * - يتم تحديث الـ `installment` والـ `group_member`.
 * 
 * 3️⃣ سيناريو التراجع عن سداد (Reversal / Audit Trail):
 * - المحاسب اكتشف خطأ في الخصم وعايز يرجعه.
 * - 🚫 ممنوع مسح السجل (لأغراض المساءلة).
 * - يتم تغيير الـ `status` إلى 'reversed'، ويتم إرجاع المبلغ للمحفظة (Credit).
 * 
 * 🛠️ ملاحظات برمجية:
 * - عمود `status` تم إضافته لدعم نظام (التراجع) بدون فقدان بيانات.
 * - عمود `received_by` يحدد الموظف (المحاسب) الذي قام بعملية سداد القسط.
 * =========================================================================================
 */

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_member_id')->constrained()->onDelete('cascade');
            $table->foreignId('installment_id')->nullable()->constrained()->onDelete('cascade');

            $table->decimal('amount', 10, 2);
            $table->date('payment_date');
            $table->string('payment_method'); // تم التغيير إلى string
            $table->string('transaction_id')->nullable();
            $table->string('receipt_image')->nullable();
            $table->text('notes')->nullable();

            $table->unsignedBigInteger('received_by')->nullable();
            $table->timestamps();

            $table->foreign('received_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
