<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lecture extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'group_id',
        'lecture_number',
        'date',
        'start_time',
        'end_time',
        'instructor_id',
        'topics_covered',
        'delivered',
        'created_by',
        'updated_by',
        'slug', // أضف slug إلى fillable
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'delivered' => 'boolean',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        // إنشاء slug تلقائيًا عند إنشاء محاضرة جديدة
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->created_by = auth()->id();
            }

            // إنشاء slug إذا لم يتم توفيره
            if (empty($model->slug)) {
                $model->slug = static::generateUniqueSlug($model);
            }
        });

        // تحديث slug عند تحديث المحاضرة
        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }

            // تحديث slug فقط إذا تم تغيير حقول مهمة
            if ($model->isDirty(['group_id', 'lecture_number', 'date'])) {
                $model->slug = static::generateUniqueSlug($model);
            }
        });
    }

    /**
     * Generate a unique slug for the lecture.
     */
    public static function generateUniqueSlug($lecture)
    {
        $group = $lecture->group;
        $lectureNumber = $lecture->lecture_number;
        $date = $lecture->date->format('Y-m-d');

        // إنشاء slug أساسي
        $baseSlug = Str::slug("{$group->name}-lecture-{$lectureNumber}-{$date}");

        // التأكد من أن الslug فريد
        $slug = $baseSlug;
        $count = 1;

        // التحقق من وجود slug مكرر وإضافة رقم إذا لزم
        while (static::where('slug', $slug)->where('id', '!=', $lecture->id)->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Get the group that owns the lecture.
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Get the instructor that teaches the lecture.
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * Get the user who created the lecture.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who updated the lecture.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the instructor evaluations for the lecture.
     */
    public function instructorEvaluations()
    {
        return $this->hasMany(InstructorEvaluation::class);
    }

    /**
     * Get the student evaluations for the lecture.
     */
    public function studentEvaluations()
    {
        return $this->hasMany(StudentEvaluation::class);
    }

    /**
     * Get the duration of the lecture in minutes.
     *
     * @return int
     */
    public function getDurationInMinutesAttribute(): int
    {
        $start = $this->start_time;
        $end = $this->end_time;

        if ($start && $end) {
            return $start->diffInMinutes($end);
        }

        return 0;
    }

    /**
     * Get the formatted time range.
     *
     * @return string
     */
    public function getTimeRangeAttribute(): string
    {
        return $this->start_time->format('H:i') . ' - ' . $this->end_time->format('H:i');
    }

    /**
     * Scope a query to only include delivered lectures.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDelivered($query)
    {
        return $query->where('delivered', true);
    }

    /**
     * Scope a query to only include upcoming lectures.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now())
            ->where('delivered', false)
            ->orderBy('date')
            ->orderBy('start_time');
    }

    /**
     * Scope a query to only include past lectures.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePast($query)
    {
        return $query->where('date', '<', now())
            ->orWhere('delivered', true)
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc');
    }

    public function areEvaluationsOpen(): bool
    {
        return $this->delivered;
    }

    /**
     * Check if instructor has evaluated all students in this lecture
     */
    public function isInstructorEvaluationComplete(): bool
    {
        $totalStudents = $this->group->activeMembers()->count();
        $evaluatedStudents = $this->instructorEvaluations()->count();

        return $totalStudents > 0 && $totalStudents === $evaluatedStudents;
    }

    /**
     * Check if all students have evaluated the instructor for this lecture
     */
    public function isStudentEvaluationComplete(): bool
    {
        $totalStudents = $this->group->activeMembers()->count();
        $evaluatedStudents = $this->studentEvaluations()
            ->whereNotNull('clarity_score')
            ->whereNotNull('engagement_score')
            ->whereNotNull('time_management_score')
            ->whereNotNull('overall_satisfaction')
            ->count();

        return $totalStudents > 0 && $totalStudents === $evaluatedStudents;
    }

}