<?php

use App\Enums\PartnerType;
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
        Schema::create('partners', function (Blueprint $table) {
            $table->id();

            // بيانات أساسية
            $table->string('name'); // اسم الشريك
            $table->string('email')->nullable(); // البريد الإلكتروني (اختياري)
            $table->string('phone')->nullable(); // رقم الهاتف
            $table->string('type')->default(PartnerType::Other->value); // نوع الشريك (agency, influencer, ...etc)
            $table->text('notes')->nullable(); // ملاحظات إضافية
            $table->boolean('is_active')->default(true); // لتفعيل / إيقاف الشريك

            // روابط السوشيال ميديا
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('website_url')->nullable();

            // تتبّع من أضاف أو عدّل
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            // Soft Delete + timestamps
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};
