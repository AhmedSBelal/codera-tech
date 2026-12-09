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
        Schema::table('group_members', function (Blueprint $table) {
            Schema::table('group_members', function (Blueprint $table) {
                $table->string('enrollment_type', 20)
                    ->default('group')          // group | private
                    ->after('status');

                // السعر قبل أي خصم (للتتبع والتقارير)
                $table->decimal('base_price', 10, 2)
                    ->nullable()
                    ->after('enrollment_type');

                $table->index(['group_id', 'enrollment_type']);
            });

            // Backfill: الطلاب القدام base_price = total_cost + discount_amount
            DB::statement('UPDATE group_members SET base_price = total_cost + discount_amount WHERE base_price IS NULL');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_members', function (Blueprint $table) {
            $table->dropIndex(['group_id', 'enrollment_type']);
            $table->dropColumn(['enrollment_type', 'base_price']);
        });
    }
};
