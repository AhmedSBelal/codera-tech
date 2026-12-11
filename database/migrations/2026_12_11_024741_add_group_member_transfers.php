<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * دعم نقل الطالب بين الجروبات — نسخة idempotent.
 *
 * MySQL ما بيعملش rollback للـ DDL، فلو الـ migration وقعت في النص بتسيب
 * جزء متطبق وجزء لأ. النسخة دي بتفحص كل خطوة قبل ما تنفذها، فتقدر تتشغل
 * على داتابيز نضيفة أو متطبق عليها جزء، وتكمّل اللي ناقص بس.
 *
 * القاعدة: مفيش صف بيتنقل ومفيش فلوس بتتحرك. العضوية القديمة بتتقفل
 * بحالتها التاريخية، والدين اللي ما اتدفعش بيتنقل كأقساط جديدة على
 * عضوية جديدة، والاتنين مربوطين بسجل في group_member_transfers.
 *
 * ⚠️ خد Backup قبل التشغيل.
 */
return new class extends Migration
{
    private const NEW_UNIQUE = 'group_members_group_active_student_unique';
    private const OLD_UNIQUE = 'group_members_group_id_student_id_unique';

    public function up(): void
    {
        // ─── 1) أعمدة النقل على group_members ───────────────────────────
        if (! Schema::hasColumn('group_members', 'carried_credit')) {
            Schema::table('group_members', function (Blueprint $table) {
                $table->decimal('carried_credit', 10, 2)->default(0)->after('total_paid')
                    ->comment('مدفوع على نفس الكورس في عضويات سابقة اتنقل منها الطالب');
            });
        }

        if (! Schema::hasColumn('group_members', 'transferred_out_amount')) {
            Schema::table('group_members', function (Blueprint $table) {
                $table->decimal('transferred_out_amount', 10, 2)->default(0)->after('carried_credit')
                    ->comment('الدين اللي اتنقل من العضوية دي لعضوية تانية');
            });
        }

        // MySQL بيرفض stored generated column لو العمود الأساسي (student_id) عليه
        // FK بـ CASCADE (خطأ 1215). وCASCADE هنا غلط أصلًا: مسح طالب كان بيمسح
        // عضوياته وتاريخه المالي. فبنحوّله لـ RESTRICT قبل العمود.
        $this->swapForeign('group_members', 'student_id', 'students', 'restrict');

        if (! Schema::hasColumn('group_members', 'active_student_key')) {
            Schema::table('group_members', function (Blueprint $table) {
                // بيبقى فيه قيمة بس لو العضوية "شاغلة مكان" في الجروب
                $table->unsignedBigInteger('active_student_key')->nullable()->after('student_id')
                    ->storedAs("IF(`status` IN ('active','suspended','pending'), `student_id`, NULL)");
            });
        }

        // ─── 2) استبدال الـ unique (الجديد الأول عشان FK الـ group_id يفضل ليه index) ──
        if (! Schema::hasIndex('group_members', self::NEW_UNIQUE)) {
            Schema::table('group_members', function (Blueprint $table) {
                $table->unique(['group_id', 'active_student_key'], self::NEW_UNIQUE);
            });
        }

        if (Schema::hasIndex('group_members', self::OLD_UNIQUE)) {
            Schema::table('group_members', function (Blueprint $table) {
                $table->dropUnique(self::OLD_UNIQUE);
            });
        }

        // ─── 3) أعمدة النقل على installments ────────────────────────────
        if (! Schema::hasColumn('installments', 'transferred_amount')) {
            Schema::table('installments', function (Blueprint $table) {
                $table->decimal('transferred_amount', 10, 2)->default(0)->after('remaining_amount')
                    ->comment('الجزء من القسط اللي اتنقل لعضوية تانية');
            });
        }

        if (! Schema::hasColumn('installments', 'transferred_from_installment_id')) {
            Schema::table('installments', function (Blueprint $table) {
                $table->unsignedBigInteger('transferred_from_installment_id')->nullable()->after('transferred_amount');
            });
        }

        if ($this->deleteRule('installments', 'installments_transferred_from_installment_id_foreign') === null) {
            Schema::table('installments', function (Blueprint $table) {
                $table->foreign('transferred_from_installment_id')->references('id')->on('installments')->restrictOnDelete();
            });
        }

        // ─── 4) سجل النقل ──────────────────────────────────────────────
        // CREATE TABLE والـ FKs بتاعته بيتنفذوا كأوامر منفصلة، فممكن الجدول
        // يكون اتعمل ناقص. لو موجود وفاضي، نعيد عمله؛ لو فيه داتا ما نلمسوش.
        if (Schema::hasTable('group_member_transfers') && DB::table('group_member_transfers')->doesntExist()) {
            Schema::drop('group_member_transfers');
        }

        if (! Schema::hasTable('group_member_transfers')) {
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
        }

        // ─── 5) حماية التاريخ المالي: CASCADE → RESTRICT ────────────────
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

        if (Schema::hasColumn('installments', 'transferred_from_installment_id')) {
            Schema::table('installments', function (Blueprint $table) {
                $table->dropConstrainedForeignId('transferred_from_installment_id');
            });
        }
        if (Schema::hasColumn('installments', 'transferred_amount')) {
            Schema::table('installments', fn (Blueprint $t) => $t->dropColumn('transferred_amount'));
        }

        // ⚠️ هيفشل لو فيه طالب ليه أكتر من عضوية في نفس الجروب (رجع لجروب قديم).
        // ما تعملش rollback بعد ما يبدأ استخدام النقل فعليًا.
        if (! Schema::hasIndex('group_members', self::OLD_UNIQUE)) {
            Schema::table('group_members', fn (Blueprint $t) => $t->unique(['group_id', 'student_id'], self::OLD_UNIQUE));
        }
        if (Schema::hasIndex('group_members', self::NEW_UNIQUE)) {
            Schema::table('group_members', fn (Blueprint $t) => $t->dropUnique(self::NEW_UNIQUE));
        }

        $columns = array_values(array_filter(
            ['active_student_key', 'carried_credit', 'transferred_out_amount'],
            fn ($c) => Schema::hasColumn('group_members', $c)
        ));
        if ($columns) {
            Schema::table('group_members', fn (Blueprint $t) => $t->dropColumn($columns));
        }

        // بعد ما الـ generated column اتشال، نقدر نرجّع CASCADE
        $this->swapForeign('group_members', 'student_id', 'students', 'cascade');
    }

    /**
     * بيبدّل الـ FK بس لو قاعدة الحذف الحالية مختلفة عن المطلوبة.
     * لو run قبل كده مسح الـ FK ووقع قبل ما يضيفه، بيضيفه بس.
     */
    private function swapForeign(string $table, string $column, string $on, string $onDelete): void
    {
        $name = "{$table}_{$column}_foreign";
        $current = $this->deleteRule($table, $name);

        if ($current === strtoupper($onDelete)) {
            return;
        }

        if ($current !== null) {
            Schema::table($table, fn (Blueprint $t) => $t->dropForeign($name));
        }

        Schema::table($table, function (Blueprint $t) use ($column, $on, $onDelete) {
            $t->foreign($column)->references('id')->on($on)->onDelete($onDelete);
        });
    }

    /** RESTRICT | CASCADE | SET NULL | NO ACTION، أو null لو الـ FK مش موجود */
    private function deleteRule(string $table, string $constraint): ?string
    {
        return DB::table('information_schema.REFERENTIAL_CONSTRAINTS')
            ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('CONSTRAINT_NAME', $constraint)
            ->value('DELETE_RULE');
    }
};



// use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;
// use Illuminate\Support\Facades\Schema;

// /**
//  * دعم نقل الطالب بين الجروبات.
//  *
//  * القاعدة: مفيش صف بيتنقل ومفيش فلوس بتتحرك. العضوية القديمة بتتقفل
//  * بحالتها التاريخية، والدين اللي ما اتدفعش بيتنقل كأقساط جديدة على
//  * عضوية جديدة، والاتنين مربوطين بسجل في group_member_transfers.
//  *
//  * ⚠️ خد Backup قبل التشغيل، وجرّبها على نسخة من الـ production الأول.
//  */
// return new class extends Migration {
//     public function up(): void
//     {
//         // ─── 1) أعمدة النقل على group_members (بفحص الأمان) ───────────────────────────
//         Schema::table('group_members', function (Blueprint $table) {
//             if (!Schema::hasColumn('group_members', 'carried_credit')) {
//                 $table->decimal('carried_credit', 10, 2)->default(0)->after('total_paid')
//                     ->comment('مدفوع على نفس الكورس في عضويات سابقة اتنقل منها الطالب');
//             }

//             if (!Schema::hasColumn('group_members', 'transferred_out_amount')) {
//                 $table->decimal('transferred_out_amount', 10, 2)->default(0)->after('carried_credit')
//                     ->comment('الدين اللي اتنقل من العضوية دي لعضوية تانية');
//             }

//             if (!Schema::hasColumn('group_members', 'active_student_key')) {
//                 $table->unsignedBigInteger('active_student_key')->nullable()->after('student_id')
//                     ->storedAs("CASE WHEN status IN ('active', 'suspended', 'pending') THEN student_id ELSE NULL END")
//                     ->comment('مفتاح فريد للطلاب النشطين فقط');
//             }
//         });

//         // ─── 2) استبدال الـ unique ──────────────────────────────────────
//         Schema::table('group_members', function (Blueprint $table) {
//             // نحاول إضافة الجديد، وإذا كان موجوداً سيتجاهل Laravel الخطأ
//             try {
//                 $table->unique(['group_id', 'active_student_key'], 'group_members_group_active_student_unique');
//             } catch (\Exception $e) {
//                 // تجاهل الخطأ إذا كان الـ Index موجوداً بالفعل
//             }
//         });

//         Schema::table('group_members', function (Blueprint $table) {
//             try {
//                 $table->dropUnique('group_members_group_id_student_id_unique');
//             } catch (\Exception $e) {
//                 // تجاهل الخطأ إذا كان الـ Index محذوفاً بالفعل
//             }
//         });

//         // ─── 3) أعمدة النقل على installments ────────────────────────────
//         Schema::table('installments', function (Blueprint $table) {
//             if (!Schema::hasColumn('installments', 'transferred_amount')) {
//                 $table->decimal('transferred_amount', 10, 2)->default(0)->after('remaining_amount')
//                     ->comment('الجزء من القسط اللي اتنقل لعضوية تانية');
//             }

//             if (!Schema::hasColumn('installments', 'transferred_from_installment_id')) {
//                 $table->foreignId('transferred_from_installment_id')->nullable()->after('transferred_amount')
//                     ->constrained('installments')->restrictOnDelete();
//             }
//         });

//         // ─── 4) سجل النقل (مصدر الحقيقة) ───────────────────────────────
//         if (!Schema::hasTable('group_member_transfers')) {
//             Schema::create('group_member_transfers', function (Blueprint $table) {
//                 $table->id();
//                 $table->foreignId('student_id')->constrained('students')->restrictOnDelete();
//                 $table->foreignId('from_group_member_id')->unique()->constrained('group_members')->restrictOnDelete();
//                 $table->foreignId('to_group_member_id')->unique()->constrained('group_members')->restrictOnDelete();
//                 $table->foreignId('from_group_id')->constrained('groups')->restrictOnDelete();
//                 $table->foreignId('to_group_id')->constrained('groups')->restrictOnDelete();

//                 $table->string('pricing_mode', 20);
//                 $table->decimal('original_price', 10, 2);
//                 $table->decimal('carried_credit_before', 10, 2)->default(0);
//                 $table->decimal('paid_before_transfer', 10, 2);
//                 $table->decimal('remaining_transferred', 10, 2);
//                 $table->decimal('new_price', 10, 2);
//                 $table->decimal('price_delta', 10, 2)->default(0);
//                 $table->decimal('new_total_cost', 10, 2);
//                 $table->decimal('refund_amount', 10, 2)->default(0);
//                 $table->foreignId('refund_transaction_id')->nullable()
//                     ->constrained('student_account_transactions')->restrictOnDelete();

//                 $table->unsignedInteger('attended_lectures_from')->default(0);
//                 $table->unsignedInteger('from_group_progress')->default(0);
//                 $table->unsignedInteger('to_group_progress')->default(0);
//                 $table->json('schedule_snapshot')->nullable();

//                 $table->text('reason');
//                 $table->text('notes')->nullable();
//                 $table->foreignId('transferred_by')->nullable()->constrained('users')->nullOnDelete();
//                 $table->timestamp('transferred_at');
//                 $table->string('idempotency_key', 64)->unique();
//                 $table->timestamps();

//                 $table->index(['student_id', 'transferred_at']);
//             });
//         }

//         // ─── 5) حماية التاريخ المالي: CASCADE → RESTRICT ────────────────
//         $this->swapForeign('payments', 'installment_id', 'installments', 'restrict');
//         $this->swapForeign('payments', 'group_member_id', 'group_members', 'restrict');
//         $this->swapForeign('installments', 'group_member_id', 'group_members', 'restrict');
//         $this->swapForeign('lecture_attendances', 'group_member_id', 'group_members', 'restrict');
//     }

//     public function down(): void
//     {
//         $this->swapForeign('lecture_attendances', 'group_member_id', 'group_members', 'cascade');
//         $this->swapForeign('installments', 'group_member_id', 'group_members', 'cascade');
//         $this->swapForeign('payments', 'group_member_id', 'group_members', 'cascade');
//         $this->swapForeign('payments', 'installment_id', 'installments', 'cascade');

//         Schema::dropIfExists('group_member_transfers');

//         Schema::table('installments', function (Blueprint $table) {
//             $table->dropConstrainedForeignId('transferred_from_installment_id');
//             $table->dropColumn('transferred_amount');
//         });

//         // ⚠️ تحذير: هذا السطر سيفشل إذا كان هناك طالب مسجل أكثر من مرة في نفس الجروب 
//         // (بسبب ميزة النقل). لا تقم بعمل rollback بعد بدء استخدام ميزة النقل فعلياً.
//         Schema::table('group_members', function (Blueprint $table) {
//             $table->unique(['group_id', 'student_id'], 'group_members_group_id_student_id_unique');
//         });

//         Schema::table('group_members', function (Blueprint $table) {
//             $table->dropUnique('group_members_group_active_student_unique');
//             $table->dropColumn(['active_student_key', 'carried_credit', 'transferred_out_amount']);
//         });
//     }

//     private function swapForeign(string $table, string $column, string $on, string $onDelete): void
//     {
//         Schema::table($table, function (Blueprint $t) use ($table, $column) {
//             $t->dropForeign("{$table}_{$column}_foreign");
//         });

//         Schema::table($table, function (Blueprint $t) use ($column, $on, $onDelete) {
//             $t->foreign($column)->references('id')->on($on)->onDelete($onDelete);
//         });
//     }
// };