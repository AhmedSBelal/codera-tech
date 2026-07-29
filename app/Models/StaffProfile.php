<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StaffProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'hire_date',
        'salary_notes',
        'skills',
        'avatar',
        'public_order',
        'is_public',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'skills' => 'json',
        'public_order' => 'integer',
        'is_public' => 'boolean',
    ];

    // Relationships
    public function translations()
    {
        return $this->hasMany(StaffProfileTranslation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Translation helper methods
    public function getTranslation($field, $language = null)
    {
        $language = $language ?? app()->getLocale() ?? 'ar';

        // ✅ التحقق من التحميل المسبق في الذاكرة
        $translationsCollection = $this->relationLoaded('translations') 
            ? $this->translations 
            : $this->translations()->get();

        $translation = $translationsCollection->firstWhere(function ($t) use ($field, $language) {
            return $t->field_name === $field && $t->language === $language;
        });

        // Fallback للغة العربية
        if (!$translation && $language !== 'ar') {
            $translation = $translationsCollection->firstWhere(function ($t) use ($field) {
                return $t->field_name === $field && $t->language === 'ar';
            });
        }

        return $translation ? $translation->field_value : null;
    }

    public function setTranslation($field, $value, $language = 'ar')
    {
        return $this->translations()->updateOrCreate(
            ['field_name' => $field, 'language' => $language],
            ['field_value' => $value]
        );
    }

    // Accessor methods
    public function getJobTitleAttribute()
    {
        return $this->getTranslation('job_title');
    }

    public function getBioAttribute()
    {
        return $this->getTranslation('bio');
    }
}
