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
        Schema::create('student_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lecture_id')->constrained()->onDelete('cascade'); // ربط بالمحاضرة
            $table->foreignId('student_id')->constrained()->onDelete('cascade'); // الطالب الذي قام بالتقييم
            $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade'); // المحاضر الذي تم تقييمه
            
            // معايير التقييم (يمكنك تعديلها حسب حاجتك)
            $table->tinyInteger('clarity_score')->nullable(); // وضوح الشرح (من 1 إلى 5)
            $table->tinyInteger('engagement_score')->nullable(); // تفاعل المحاضر (من 1 إلى 5)
            $table->tinyInteger('time_management_score')->nullable(); // إدارة الوقت (من 1 إلى 5)
            $table->tinyInteger('overall_satisfaction')->nullable(); // الرضا العام (من 1 إلى 5)
            
            $table->text('student_feedback')->nullable(); // ملاحظات الطالب على المحاضر
            $table->string('evaluation_token')->nullable();
            $table->timestamp('token_expires_at')->nullable();
            $table->timestamp('submitted_at')->nullable();

            
            $table->timestamps();
            $table->softDeletes();

            // لضمان أن الطالب لا يقيم نفس المحاضر في نفس المحاضرة أكثر من مرة
            $table->unique(['lecture_id', 'student_id', 'instructor_id'], 'student_eval_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_evaluations');
    }
};
