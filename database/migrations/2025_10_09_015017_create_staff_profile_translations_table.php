<?php

use Carbon\Language;
use App\Enums\Languages;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('staff_profile_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_profile_id')->constrained()->onDelete('cascade');
            $table->string('language')->default(Languages::AR->value);
            $table->string('field_name');
            $table->longText('field_value');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['staff_profile_id', 'language', 'field_name'],
                'staff_profile_trans_unique'
            );
            $table->index(['staff_profile_id', 'language']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_profiles_translations');
    }
};
