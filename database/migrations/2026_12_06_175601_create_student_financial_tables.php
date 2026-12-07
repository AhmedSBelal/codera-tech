<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ============================================================
        // ✅ جدول الحساب المالي للطالب (Student Account)
        // كل طالب ليه حساب واحد بس — بيمثل "المحفظة" أو الرصيد الحالي
        // ============================================================
        Schema::create('student_accounts', function (Blueprint $table) {
            // المفتاح الأساسي للحساب (Auto-increment)
            $table->id();

            // ربط الحساب بالطالب — unique عشان كل طالب ليه حساب واحد بس (1-to-1)
            // cascadeOnUpdate: لو الـ student_id اتغير، يتحدث هنا تلقائيًا
            $table->foreignId('student_id')->unique()->constrained()->cascadeOnUpdate();

            // الرصيد الحالي للطالب (12 رقم إجمالي، 2 decimal)
            // موجب = الطالب له فلوس / سالب = عليه فلوس (حسب الـ business rule عندك)
            // ملاحظة: ده "derived value" المفروض يتحدث مع كل transaction
            $table->decimal('balance', 12, 2)->default(0);

            // created_at + updated_at — لتتبع وقت إنشاء وتعديل الحساب
            $table->timestamps();
        });

        // ============================================================
        // ✅ دفتر الحركات المالية (Ledger / Transaction Journal)
        // ده الـ "source of truth" — كل حركة على الحساب بتتسجل هنا
        // الـ balance في الجدول السابق مجرد cache، لكن الحقيقة هنا
        // ============================================================
        Schema::create('student_account_transactions', function (Blueprint $table) {
            // المفتاح الأساسي للحركة
            $table->id();

            // الحساب اللي الحركة دي بتخصه — FK لـ student_accounts
            // cascadeOnUpdate: لو id الحساب اتغير (نادرًا)، يتحدث هنا
            $table->foreignId('student_account_id')->constrained()->cascadeOnUpdate();

            // نوع الحركة — بيحدد معناها في الـ business logic:
            // DEPOSIT             = إيداع من ولي الأمر
            // INSTALLMENT_PAYMENT = دفع قسط
            // REFUND              = استرداد مبلغ للطالب
            // ADJUSTMENT          = تعديل يدوي (تصحيح خطأ أو تسوية)
            // REVERSAL            = عكس حركة سابقة (إلغاء)
            // OPENING_BALANCE     = رصيد افتتاحي عند ترحيل بيانات قديمة
            $table->string('type');

            // اتجاه الحركة — CREDIT (زيادة الرصيد) أو DEBIT (نقص الرصيد)
            // منفصل عن type عشان يخليك قادر تعمل أي نوع بأي اتجاه
            // (مثال: REFUND ممكن يكون CREDIT، ADJUSTMENT ممكن يكون أي اتجاه)
            $table->string('direction');

            // قيمة الحركة (دايمًا موجبة) — الاتجاه هو اللي يحدد زيادة أو نقص
            // فصل الـ amount عن الـ direction يمنع الأخطاء ويخلي الـ reports أسهل
            $table->decimal('amount', 12, 2);

            // حالة الحركة:
            // posted   = معتمدة ومؤثرة على الرصيد (default)
            // pending  = معلقة، لم تؤثر على الرصيد بعد (مثلًا دفع أونلاين لم يتأكد)
            // reversed = اتلغت (عن طريق حركة REVERSAL)
            $table->string('status')->default('posted');

            // وسيلة الدفع اللي استُخدمت (cash, bank_transfer, card, vodafone_cash...)
            // nullable لأن مش كل الحركات ليها دفع فعلي (زي OPENING_BALANCE)
            $table->string('payment_method')->nullable();

            // رقم مرجعي خارجي — رقم إيصال، رقم تحويل بنكي، transaction_id من بوابة الدفع
            // مفيد للـ reconciliation مع البنك أو الـ payment gateway
            $table->string('reference_number')->nullable();

            // ملاحظات حرة — سبب الحركة، تفاصيل إضافية، تعليق الموظف
            $table->text('notes')->nullable();

            // المستخدم اللي سجّل الحركة (موظف الحسابات مثلًا)
            // nullable + nullOnDelete: لو المستخدم اتحذف، الحركة تفضل لكن created_by يبقى null
            // (مهم جدًا للـ audit trail — من المستحيل نضيع أثر الحركة)
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            // وقت ترحيل الحركة فعليًا (posted date)
            // ممكن يختلف عن created_at (مثلًا حركة اتعملت pending النهاردة واتعتمدت بكرة)
            $table->timestamp('posted_at');

            // لو الحركة دي "عكس" لحركة سابقة، هنا بنخزن id الحركة الأصلية
            // بدون FK عشان نتجنب circular reference (الحركة الأصلية والـ reversal بيشاوروا على بعض)
            // لكن لازم تعمل عليه index لو بتعمل queries كتير على reversed transactions
            $table->unsignedBigInteger('reversal_of_id')->nullable();

            // مفتاح منع التكرار (Idempotency) — عشان نمنع تسجيل نفس العملية مرتين
            // مثال: لو بوابة الدفع بعتت webhook مرتين، الـ unique constraint هيمنع التكرار
            // القيمة دي بتتولد في التطبيق (مثلًا UUID أو hash من بيانات العملية)
            $table->string('idempotency_key')->unique()->nullable();

            // created_at + updated_at
            $table->timestamps();
        });

        // ============================================================
        // ✅ ربط الحركات بالأقساط (Installment Payments)
        // جدول وسيط — بيقول "الحركة الفلانية دفعت كذا من القسط الفلاني"
        // ليه جدول منفصل؟ لأن حركة واحدة قد تدفع أكثر من قسط (split payment)
        // ============================================================
        Schema::create('installment_payments', function (Blueprint $table) {
            // المفتاح الأساسي
            $table->id();

            // الحركة المالية اللي بتدفع (FK لـ student_account_transactions)
            // لو الحركة دي اتمسحت، الربط يختفي (لكن الحركة نفسها في الغالب مش هتتمسح)
            $table->foreignId('account_transaction_id')->constrained('student_account_transactions')->cascadeOnUpdate();

            // القسط اللي اتدفع (FK لجدول installments)
            $table->foreignId('installment_id')->constrained()->cascadeOnUpdate();

            // المبلغ المخصص لهذا القسط من إجمالي الحركة
            // مهم لو الحركة بتدفع أكثر من قسط — كل صف بياخد جزئه
            // مجموع الـ amount في صفوف نفس الحركة = amount الحركة الأصلية
            $table->decimal('amount', 12, 2);

            // created_at + updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // الترتيب مهم — الأبناء الأول ثم الآباء
        Schema::dropIfExists('installment_payments');
        Schema::dropIfExists('student_account_transactions');
        Schema::dropIfExists('student_accounts');
    }
};
