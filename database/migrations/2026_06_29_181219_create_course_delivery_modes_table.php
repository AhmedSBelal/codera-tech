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
        Schema::create('course_delivery_modes', function (Blueprint $table) {
            $table->id();
 
            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();
 
            // Validated against App\Enums\DeliveryMode at the application layer.
            // Kept as a plain string (not a native MySQL ENUM) so new modes
            // can be added without a schema migration.
            $table->string('mode', 32);
 
            $table->decimal('price', 12, 2);
 
            $table->unsignedSmallInteger('installments_count')->default(1);
 
            // Optional default discount baked into this specific delivery mode.
            // Distinct from course_discounts: this is a built-in price reduction
            // for choosing this mode (e.g. "online is naturally cheaper"),
            // not a promotional discount campaign.
            $table->string('default_discount_type', 16)->nullable();
            $table->decimal('default_discount_value', 12, 2)->nullable();
 
            $table->boolean('is_active')->default(true);
 
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
 
            $table->timestamps();
            $table->softDeletes();
 
            // A course cannot have two rows for the same delivery mode at once.
            $table->unique(['course_id', 'mode']);
 
            $table->index(['course_id', 'is_active']);

            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_delivery_modes');
    }
};
