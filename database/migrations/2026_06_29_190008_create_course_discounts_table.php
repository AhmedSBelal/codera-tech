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
        Schema::create('course_discounts', function (Blueprint $table) {
            $table->id();
 
            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();
 
            // 'percentage' or 'fixed' — validated against App\Enums\DiscountType.
            $table->string('type', 16);
 
            // For 'percentage' this is a value 0-100. For 'fixed' this is a money amount.
            // Interpretation is resolved in the model/service layer based on `type`.
            $table->decimal('value', 12, 2);
 
            $table->string('reason')->nullable();
 
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_to')->nullable();
 
            $table->boolean('is_active')->default(true);
 
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
 
            $table->timestamps();
            $table->softDeletes();
 
            // Stacking is allowed (confirmed), so no uniqueness constraint
            // limiting one active discount per course.
            $table->index(['course_id', 'is_active']);
            $table->index(['valid_from', 'valid_to']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_discounts');
    }
};
