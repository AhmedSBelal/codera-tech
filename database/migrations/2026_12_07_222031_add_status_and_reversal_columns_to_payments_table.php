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
        Schema::table('payments', function (Blueprint $table) {
            // نضيف العمود كـ nullable عشان ما يبوظش الداتا القديمة الموجودة بالفعل
            $table->foreignId('account_transaction_id')
                  ->nullable()
                  ->after('installment_id')
                  ->constrained('student_account_transactions')
                  ->nullOnDelete(); // لو الحركة اتمسحت (نظرياً)، الدفعة تفضل محفوظة للأرشفة
            

            // ✅ إضافة حالة الدفعة (شغالة أو ملغية)
            $table->string('status')->default('completed')->after('amount'); 
            
            // ✅ إضافة الموظف اللي عمل التراجع (Foreign Key)
            $table->foreignId('reversed_by')
                  ->nullable()
                  ->after('received_by')
                  ->constrained('users')
                  ->nullOnDelete();
                  
            // ✅ وقت التراجع
            $table->timestamp('reversed_at')->nullable()->after('reversed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['account_transaction_id']);
            $table->dropColumn('account_transaction_id');
            // ✅ لازم نفك الـ Foreign Key الأول قبل ما نمسح العمود
            $table->dropForeign(['reversed_by']);
            
            // ✅ مسح الأعمدة
            $table->dropColumn(['status', 'reversed_by', 'reversed_at']);
        });
    }
};
