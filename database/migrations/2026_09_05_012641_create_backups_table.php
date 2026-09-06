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
        Schema::create('backups', function (Blueprint $table) {
            $table->id();
            
            // اسم ملف النسخة الاحتياطية
            $table->string('filename')->comment('اسم ملف النسخة الاحتياطية');
            
            // اسم الـ Disk المستخدم (مثل: local, google, s3)
            $table->string('disk', 50)->comment('وسيط التخزين المستخدم');
            
            // المسار الكامل للملف داخل الـ Disk
            $table->string('path')->comment('المسار النسبي للملف');
            
            // حجم الملف بالبايت (نستخدم unsignedBigInteger لدعم الملفات أكبر من 2 جيجا)
            $table->unsignedBigInteger('size')->default(0)->comment('حجم الملف بالبايت');

             // حجم قاعدة البيانات وقت أخذ النسخة (بنفس طريقة حساب information_schema)
            $table->unsignedBigInteger('db_size')->nullable()->comment('حجم بيانات الداتابيز وقت النسخ (data_length + index_length)');
            
            // نوع النسخة (مثل: full, database_only, files_only)
            $table->string('type', 50)->default('full')->comment('نوع النسخة الاحتياطية');
            
            // حالة النسخة (مثل: pending, processing, completed, failed)
            $table->string('status', 50)->default('pending')->comment('حالة عملية النسخ');
            
            $table->timestamps();

            // إضافة فهارس (Indexes) لتحسين سرعة الاستعلام
            $table->index('disk');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('backups');
    }
};
