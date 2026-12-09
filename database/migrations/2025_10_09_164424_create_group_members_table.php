<?php

use App\Enums\GroupMemberStatus;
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
        Schema::create('group_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('student_id');
            $table->timestamp('joined_at');
            $table->timestamp('left_at')->nullable();
            $table->string('status')->default(GroupMemberStatus::Active->value);
            $table->decimal('discount_amount', 10, 2)->default(0); //  مبلغ الخصم (لو فيه) للطالب دا بس
            $table->decimal('total_cost', 10, 2); // السعر الإجمالي للطالب (بعد الخصم لو فيه) او لو الطالب بيدفع خاص
            $table->enum('payment_method', ['full', 'installments']); // طريقة السداد
            $table->text('notes')->nullable();
            $table->timestamp('last_payment_at')->nullable();
            $table->decimal('total_paid', 10, 2)->default(0);
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->unique(['group_id', 'student_id']);
            $table->index(['student_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_members');
    }
};
