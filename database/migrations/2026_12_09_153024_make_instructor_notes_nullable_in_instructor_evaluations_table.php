<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('instructor_evaluations', function (Blueprint $table) {
            Schema::table('instructor_evaluations', function (Blueprint $table) {
                $table->text('instructor_notes')->nullable()->change();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('instructor_evaluations', function (Blueprint $table) {
            // ✅ أولاً: تحديث كل القيم NULL إلى نص فارغ لتجنب خطأ NOT NULL
            DB::table('instructor_evaluations')
                ->whereNull('instructor_notes')
                ->update(['instructor_notes' => '']);
            $table->text('instructor_notes')->nullable(false)->change();
        });
    }
};
