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
        'lecture_duration_hours',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'delivery_modes' => 'array',
        'default_price' => 'decimal:2',
        'is_active' => 'boolean',
        'lectures_count' => 'integer',
        'lecture_duration_hours' => 'decimal:2',
        'total_hours' => 'decimal:2',
        'default_lectures_count' => 'integer',      // ✅ integer
    ];

    protected static function boot()
    {
        parent::boot();

        // قبل الحفظ، احسب total_hours
        static::saving(function ($course) {
            $course->calculateTotalHours();
        });
    }

    public function calculateTotalHours(): void
    {
        if ($this->lectures_count && $this->lecture_duration_hours) {
            $this->total_hours = $this->lectures_count * $this->lecture_duration_hours;
        }
    }

    public function getTotalHoursAttribute($value)
    {
        // لو القيمة موجودة في الداتابيز، استخدمها
        if ($value !== null) {
            return $value;
        }

        // وإلا احسبها
        if ($this->lectures_count && $this->lecture_duration_hours) {
            return $this->lectures_count * $this->lecture_duration_hours;
        }

        return null;
    }

    // ✅ Accessor لصيغة نصية للمدة
    public function getFormattedDurationAttribute(): string
    {
        if (! $this->total_hours) {
            return 'غير محدد';
        }

        $hours = floor($this->total_hours);
        $minutes = ($this->total_hours - $hours) * 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours} ساعة و {$minutes} دقيقة";
        } elseif ($hours > 0) {
            return "{$hours} ساعة";
        } else {
            return "{$minutes} دقيقة";
        }
    }

    // ✅ Accessor لصيغة نصية لعدد المحاضرات
    public function getFormattedLecturesCountAttribute(): string
    {
        return $this->lectures_count
            ? "{$this->lectures_count} محاضرة"
            : 'غير محدد';
    }

    // ✅ Accessor لصيغة نصية لمدة المحاضرة
    public function getFormattedLectureDurationAttribute(): string
    {
        if (! $this->lecture_duration_hours) {
            return 'غير محدد';
        }

        $hours = floor($this->lecture_duration_hours);
        $minutes = ($this->lecture_duration_hours - $hours) * 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours} ساعة و {$minutes} دقيقة";
        } elseif ($hours > 0) {
            return "{$hours} ساعة";
        } else {
            return "{$minutes} دقيقة";
        }
    }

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

        // ✅ السحر هنا: التحقق مما إذا كانت العلاقة محملة مسبقاً في الذاكرة
        $translationsCollection = $this->relationLoaded('translations')
            ? $this->translations
            : $this->translations()->get(); // Fallback في حالة عدم التحميل المسبق

        // البحث في الـ Collection (بدون Query جديد)
        $translation = $translationsCollection->firstWhere(function ($t) use ($field, $language) {
            return $t->field_name === $field && $t->language === $language;
        });

        // Fallback للغة العربية إذا لم توجد ترجمة للغة الحالية
        if (! $translation && $language !== 'ar') {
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
