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
        Schema::create('lecture_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lecture_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('group_member_id')->nullable()->constrained()->onDelete('cascade');
            
            // ✅ حالة الحضور
            $table->string('status')->default('present');
            // present, absent, late, excused
            
            // ✅ تفاصيل الحضور
            $table->time('check_in_time')->nullable(); // وقت الحضور الفعلي
            $table->time('check_out_time')->nullable(); // وقت الانصراف
            $table->integer('minutes_late')->default(0); // عدد دقائق التأخير
            
            // ✅ ملاحظات
            $table->text('notes')->nullable(); // ملاحظات المدرب
            $table->unsignedBigInteger('marked_by')->nullable(); // من سجل الحضور
            
            $table->timestamps();
            $table->softDeletes();
            
            // ✅ الطالب ما يقدرش يكون مسجل مرتين في نفس المحاضرة
            $table->unique(['lecture_id', 'student_id'], 'attendance_unique');
            
            // ✅ indexes للأداء
            $table->index(['lecture_id', 'status']);
            $table->index(['student_id', 'status']);

            // Foreign keys
            $table->foreign('marked_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lecture_attendances');
    }
};
