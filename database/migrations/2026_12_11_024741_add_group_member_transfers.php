<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * دعم نقل الطالب بين الجروبات.
 *
 * القاعدة: مفيش صف بيتنقل ومفيش فلوس بتتحرك. العضوية القديمة بتتقفل
 * بحالتها التاريخية، والدين اللي ما اتدفعش بيتنقل كأقساط جديدة على
 * عضوية جديدة، والاتنين مربوطين بسجل في group_member_transfers.
 *
 * ⚠️ خد Backup قبل التشغيل، وجرّبها على نسخة من الـ production الأول.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ─── 1) أعمدة النقل على group_members ───────────────────────────
        Schema::table('group_members', function (Blueprint $table) {
            $table->decimal('carried_credit', 10, 2)->default(0)->after('total_paid')
                ->comment('مدفوع على نفس الكورس في عضويات سابقة اتنقل منها الطالب');

            $table->decimal('transferred_out_amount', 10, 2)->default(0)->after('carried_credit')
                ->comment('الدين اللي اتنقل من العضوية دي لعضوية تانية');

            // بيبقى فيه قيمة بس لو العضوية "شاغلة مكان" في الجروب
            $table->unsignedBigInteger('active_student_key')->nullable()->after('student_id')
                ->storedAs("IF(`status` IN ('active','suspended','pending'), `student_id`, NULL)");
        });

        // ─── 2) استبدال الـ unique ──────────────────────────────────────
        // القديم (group_id, student_id) كان بيمنع الطالب يرجع لجروب كان فيه.
        // الجديد: عضوية "شاغلة" واحدة بس لكل طالب في الجروب، والتاريخية مسموحة.
        // بنضيف الجديد الأول عشان FK الـ group_id يفضل ليه index طول الوقت.
        Schema::table('group_members', function (Blueprint $table) {
            $table->unique(['group_id', 'active_student_key'], 'group_members_group_active_student_unique');
        });

        Schema::table('group_members', function (Blueprint $table) {
            $table->dropUnique('group_members_group_id_student_id_unique');
        });

        // ─── 3) أعمدة النقل على installments ────────────────────────────
        Schema::table('installments', function (Blueprint $table) {
            $table->decimal('transferred_amount', 10, 2)->default(0)->after('remaining_amount')
                ->comment('الجزء من القسط اللي اتنقل لعضوية تانية');

            $table->foreignId('transferred_from_installment_id')->nullable()->after('transferred_amount')
                ->constrained('installments')->restrictOnDelete();
        });

        // ─── 4) سجل النقل (مصدر الحقيقة لأي حركة نقل) ───────────────────
        Schema::create('group_member_transfers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
            $table->foreignId('from_group_member_id')->unique()->constrained('group_members')->restrictOnDelete();
            $table->foreignId('to_group_member_id')->unique()->constrained('group_members')->restrictOnDelete();
            $table->foreignId('from_group_id')->constrained('groups')->restrictOnDelete();
            $table->foreignId('to_group_id')->constrained('groups')->restrictOnDelete();

            $table->string('pricing_mode', 20);
            $table->decimal('original_price', 10, 2);
            $table->decimal('carried_credit_before', 10, 2)->default(0);
            $table->decimal('paid_before_transfer', 10, 2);
            $table->decimal('remaining_transferred', 10, 2);
            $table->decimal('new_price', 10, 2);
            $table->decimal('price_delta', 10, 2)->default(0);
            $table->decimal('new_total_cost', 10, 2);
            $table->decimal('refund_amount', 10, 2)->default(0);
            $table->foreignId('refund_transaction_id')->nullable()
                ->constrained('student_account_transactions')->restrictOnDelete();

            $table->unsignedInteger('attended_lectures_from')->default(0);
            $table->unsignedInteger('from_group_progress')->default(0);
            $table->unsignedInteger('to_group_progress')->default(0);
            $table->json('schedule_snapshot')->nullable();

            $table->text('reason');
            $table->text('notes')->nullable();
            $table->foreignId('transferred_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('transferred_at');
            $table->string('idempotency_key', 64)->unique();
            $table->timestamps();

            $table->index(['student_id', 'transferred_at']);
        });

        // ─── 5) حماية التاريخ المالي: CASCADE → RESTRICT ────────────────
        // حذف قسط كان بيمسح دفعاته، وحذف عضوية كان بيمسح أقساطها وحضورها.
        $this->swapForeign('payments', 'installment_id', 'installments', 'restrict');
        $this->swapForeign('payments', 'group_member_id', 'group_members', 'restrict');
        $this->swapForeign('installments', 'group_member_id', 'group_members', 'restrict');
        $this->swapForeign('lecture_attendances', 'group_member_id', 'group_members', 'restrict');
    }

    public function down(): void
    {
        $this->swapForeign('lecture_attendances', 'group_member_id', 'group_members', 'cascade');
        $this->swapForeign('installments', 'group_member_id', 'group_members', 'cascade');
        $this->swapForeign('payments', 'group_member_id', 'group_members', 'cascade');
        $this->swapForeign('payments', 'installment_id', 'installments', 'cascade');

        Schema::dropIfExists('group_member_transfers');

        Schema::table('installments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('transferred_from_installment_id');
            $table->dropColumn('transferred_amount');
        });

        // ⚠️ هيفشل لو فيه طالب بقاله أكتر من عضوية في نفس الجروب (رجع لجروب قديم).
        // وعضويات/أقساط حالتها transferred هتفضل موجودة؛ ما تعملش rollback
        // بعد ما يبدأ استخدام النقل فعليًا.
        Schema::table('group_members', function (Blueprint $table) {
            $table->unique(['group_id', 'student_id'], 'group_members_group_id_student_id_unique');
        });

        Schema::table('group_members', function (Blueprint $table) {
            $table->dropUnique('group_members_group_active_student_unique');
            $table->dropColumn(['active_student_key', 'carried_credit', 'transferred_out_amount']);
        });
    }

    private function swapForeign(string $table, string $column, string $on, string $onDelete): void
    {
        Schema::table($table, function (Blueprint $t) use ($table, $column) {
            $t->dropForeign("{$table}_{$column}_foreign");
        });

        Schema::table($table, function (Blueprint $t) use ($column, $on, $onDelete) {
            $t->foreign($column)->references('id')->on($on)->onDelete($onDelete);
        });
    }
};