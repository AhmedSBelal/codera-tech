<?php

use App\Enums\EmailStatus;
use App\Enums\EmailPriority;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('custom_emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            $table->string('subject');
            $table->longText('body');
            $table->string('priority')->default(EmailPriority::Normal->value);
            $table->enum('recipient_type', ['single', 'multiple', 'all']);
            $table->integer('recipient_count')->default(0);
            $table->json('attachments')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->string('status')->default(EmailStatus::Pending->value);
            $table->boolean('send_copy_to_sender')->default(false);
            $table->text('error_message')->nullable();
            $table->timestamps();
            
            $table->index(['sender_id', 'status']);
            $table->index('scheduled_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_emails');
    }
};
