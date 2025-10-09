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
        'delivery_modes',
        'default_price',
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
    
}
