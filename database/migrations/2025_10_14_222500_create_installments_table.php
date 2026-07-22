<?php

use App\Enums\InstallmentStatus;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_member_id')->constrained()->onDelete('cascade');

            $table->integer('installment_number');
            $table->decimal('due_amount', 10, 2);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('remaining_amount', 10, 2);
            $table->integer('due_on_lecture_number')->nullable();

            $table->date('due_date')->nullable();
            $table->string('status')->default(InstallmentStatus::PENDING->value);
            $table->timestamp('paid_at')->nullable();
            

            $table->timestamps();

            $table->unique(['group_member_id', 'installment_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installments');
    }
};
