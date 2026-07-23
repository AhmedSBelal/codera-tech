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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            $table->string('slug')->unique();
            // $table->json('delivery_modes'); // ['online', 'offline', 'hybrid']

            $table->decimal('default_price', 10, 2)->default(0);

            $table->unsignedInteger('lectures_count')->nullable();

            $table->decimal('lecture_duration_hours', 4, 2)
                ->nullable()
                ->comment('مدة المحاضرة بالساعة (مثلاً 1.5 = ساعة ونص)');

                $table->decimal('total_hours', 6, 2)
                ->nullable()
                ->comment('إجمالي ساعات الكورس = عدد المحاضرات × مدة المحاضرة');
           
            
            $table->boolean('is_active')->default(true);

           
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
