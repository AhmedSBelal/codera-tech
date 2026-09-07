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
        Schema::table('students', function (Blueprint $table) {
            // Make email nullable — not every walk-in / phone lead provides one.
            $table->string('email')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // NOTE: if any rows have NULL email by the time this rolls back,
        // this will fail. You'd need to backfill placeholder emails first.
        Schema::table('students', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
        });
    }
};
