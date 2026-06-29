<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'slug',
        'default_price',
        'lectures_count',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'delivery_modes' => 'array',
        'default_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function translations()
    {
        return $this->hasMany(CourseTranslation::class);
    }

    public function groups()
    {
        return $this->hasMany(Group::class);
    }

    public function deliveryModes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\CourseDeliveryMode::class);
    }

    public function discounts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\CourseDiscount::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class, 'interested_course_id');
    }

    // Translation helper methods
    public function getTranslation($field, $language = null)
    {
        $language = $language ?? app()->getLocale() ?? 'ar';

        $translation = $this->translations()
            ->where('field_name', $field)
            ->where('language', $language)
            ->first();

        if (!$translation && $language !== 'ar') {
            $translation = $this->translations()
                ->where('field_name', $field)
                ->where('language', 'ar')
                ->first();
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
    public function getTitleAttribute()
    {
        return $this->getTranslation('title');
    }

    public function getDescriptionAttribute()
    {
        return $this->getTranslation('description');
    }

    public function getContentAttribute()
    {
        return $this->getTranslation('content');
    }

    public function getShortDescriptionAttribute()
    {
        return $this->getTranslation('short_description');
    }

    public function getFinalOutputAttribute()
    {
        return $this->getTranslation('final_output');
    }

    public function getCourseGoalsAttribute()
    {
        $goals = $this->getTranslation('course_goals');
        return $goals ? json_decode($goals, true) : [];
    }

    public function getCourseOutlineAttribute()
    {
        $outline = $this->getTranslation('course_outline');
        return $outline ? json_decode($outline, true) : [];
    }

    public function getDurationAttribute()
    {
        return $this->getTranslation('duration');
    }

    public function getPrerequisitesAttribute()
    {
        return $this->getTranslation('prerequisites');
    }

    public function getTargetAudienceAttribute()
    {
        return $this->getTranslation('target_audience');
    }

    public function getCertificateAttribute()
    {
        return $this->getTranslation('certificate');
    }

}
