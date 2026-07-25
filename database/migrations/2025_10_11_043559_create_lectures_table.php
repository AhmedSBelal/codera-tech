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
        Schema::create('lectures', function (Blueprint $table) {
            $table->id();

            $table->string('slug')->unique();

            $table->foreignId('group_id')->constrained('groups')->onDelete('cascade');

            $table->foreignId('schedule_id')
                ->nullable()
                ->constrained('group_schedules')
                ->onDelete('set null');

            $table->boolean('is_manual')->default(false);

            $table->integer('lecture_number');

            $table->date('date');

            $table->time('start_time');
            $table->time('end_time');

            $table->string('meeting_link')->nullable();

            $table->string('room')->nullable();
            $table->string('actual_room')->nullable();

            $table->unsignedBigInteger('instructor_id')->nullable();

            $table->text('topics_covered')->nullable();

            $table->string('status')->default('scheduled');
            // scheduled, delivered, cancelled, postponed

            $table->text('notes')->nullable();
            
            $table->text('cancel_reason')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('instructor_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');

            $table->unique(['group_id', 'lecture_number']);
            $table->index(['date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lectures');
    }
};
