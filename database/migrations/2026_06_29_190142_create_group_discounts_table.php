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
        Schema::create('group_discounts', function (Blueprint $table) {
            $table->id();
 
            $table->foreignId('group_id')
                ->constrained('groups')
                ->cascadeOnDelete();
 
            // 'percentage' or 'fixed' — validated against App\Enums\DiscountType.
            $table->string('type', 16);
 
            $table->decimal('value', 12, 2);
 
            $table->string('reason')->nullable();
 
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_to')->nullable();
 
            $table->boolean('is_active')->default(true);
 
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
 
            $table->timestamps();
            $table->softDeletes();
 
            $table->index(['group_id', 'is_active']);
            $table->index(['valid_from', 'valid_to']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_discounts');
    }
};
