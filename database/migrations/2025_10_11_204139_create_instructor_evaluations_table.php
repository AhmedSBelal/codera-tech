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
        Schema::create('instructor_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lecture_id')->constrained()->onDelete('cascade'); // ربط بالمحاضرة
            $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade'); // المحاضر الذي قام بالتقييم
            $table->foreignId('student_id')->constrained()->onDelete('cascade'); // الطالب الذي تم تقييمه
            
            // معايير التقييم (يمكنك تعديلها حسب حاجتك)
            $table->tinyInteger('participation_score'); // درجة المشاركة (من 1 إلى 5)
            $table->tinyInteger('understanding_score'); // درجة فهم الطالب للمادة (من 1 إلى 5)
            $table->tinyInteger('homework_completion'); // إتمام الواجبات (من 1 إلى 5)
            
            $table->text('instructor_notes'); // ملاحظات المحاضر على الطالب
            
            $table->timestamps();
            $table->softDeletes();

            // لضمان أن المحاضر لا يقيم نفس الطالب في نفس المحاضرة أكثر من مرة
            $table->unique(['lecture_id', 'instructor_id', 'student_id'], 'instructor_eval_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instructor_evaluations');
    }
};
