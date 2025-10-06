<?php

use App\Enums\Languages;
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
        Schema::create('branch_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->onDelete('cascade');
            $table->string('language')->default(Languages::AR->value);
            $table->string('field_name');
            $table->longText('field_value');
            $table->timestamps();
            $table->softDeletes();
            
            $table->unique(['branch_id', 'language', 'field_name']);
            $table->index(['branch_id', 'language']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branch_translations');
    }
};
