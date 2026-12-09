<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
            $table->text('instructor_notes')->nullable(false)->change();
        });
    }
};
