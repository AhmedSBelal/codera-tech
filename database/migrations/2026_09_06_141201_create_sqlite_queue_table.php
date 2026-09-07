<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'sqlite_queue';

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // إنشاء ملف الـ SQLite لو مش موجود
        $dbFile = config('database.connections.sqlite_queue.database');
        if (! file_exists($dbFile)) {
            touch($dbFile);
        }

        Schema::connection('sqlite_queue')->create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::connection('sqlite_queue')->create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('sqlite_queue')->dropIfExists('jobs');
        Schema::connection('sqlite_queue')->dropIfExists('failed_jobs');
    }
};
