<?php

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('campaign_id')->nullable()->constrained('marketing_campaigns')->nullOnDelete();
            
            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('phone');
            $table->unsignedBigInteger('interested_course_id')->nullable();
            $table->string('preferred_mode')->nullable();
            $table->string('source')->default(LeadSource::Other->value);
            $table->text('message')->nullable();
            $table->string('status')->default(LeadStatus::New->value);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('interested_course_id')->references('id')->on('courses')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            
            $table->index(['status', 'source']);
            $table->index(['branch_id', 'status']);
            $table->index(['campaign_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
