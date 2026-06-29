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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); // INV-2026-0001
            $table->foreignId('group_member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('installment_id')->nullable()->constrained()->nullOnDelete();
            
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('remaining_amount', 10, 2);
            
            $table->string('status')->default('pending'); // pending, partial, paid, cancelled, overdue
            $table->date('due_date')->nullable();
            $table->timestamp('issued_at');
            $table->text('notes')->nullable();
            
            // ✅ دعم اللغات
            $table->string('language', 5)->default('ar'); // ar, en
            
            // ✅ الاستعداد للإشعارات
            $table->boolean('is_notified')->default(false);
            $table->timestamp('notified_at')->nullable();
            
            $table->unsignedBigInteger('issued_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('issued_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['group_member_id', 'status']);
            $table->index(['due_date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
