<?php

// namespace App\Models;

// use App\Enums\LectureStatus;
// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\Relations\BelongsTo;
// use Illuminate\Database\Eloquent\SoftDeletes;
// use Illuminate\Support\Str;

// class Lecture extends Model
// {
//     use HasFactory, SoftDeletes;

//     /**
//      * The attributes that are mass assignable.
//      *
//      * @var array<int, string>
//      */
//     protected $fillable = [
//         'group_id',
//         'schedule_id',
//         'lecture_number',
//         'date',
//         'start_time',
//         'end_time',
//         'instructor_id',
//         'topics_covered',
//         'status',
//         'actual_room',
//         'meeting_link',
//         'created_by',
//         'updated_by',
//         'slug', // أضف slug إلى fillable
//     ];

//     /**
//      * The attributes that should be cast.
//      *
//      * @var array<string, string>
//      */
//     protected $casts = [
//         'date' => 'date',
//         'start_time' => 'datetime:H:i',
//         'end_time' => 'datetime:H:i',
//         'status' => LectureStatus::class,
//     ];

//     /**
//      * Boot the model.
//      */
//     protected static function boot()
//     {
//         parent::boot();

//         // إنشاء slug تلقائيًا عند إنشاء محاضرة جديدة
//         static::creating(function ($model) {
//             if (auth()->check()) {
//                 $model->created_by = auth()->id();
//             }

//             // إنشاء slug إذا لم يتم توفيره
//             if (empty($model->slug)) {
//                 $model->slug = static::generateUniqueSlug($model);
//             }
//         });

//         // تحديث slug عند تحديث المحاضرة
//         static::updating(function ($model) {
//             if (auth()->check()) {
//                 $model->updated_by = auth()->id();
//             }

//             // تحديث slug فقط إذا تم تغيير حقول مهمة
//             if ($model->isDirty(['group_id', 'lecture_number', 'date'])) {
//                 $model->slug = static::generateUniqueSlug($model);
//             }
//         });
//     }

//     /**
//      * Generate a unique slug for the lecture.
//      */
//     public static function generateUniqueSlug($lecture)
//     {
//         $group = $lecture->group;
//         $lectureNumber = $lecture->lecture_number;
//         $date = $lecture->date->format('Y-m-d');

//         // إنشاء slug أساسي
//         $baseSlug = Str::slug("{$group->name}-lecture-{$lectureNumber}-{$date}");

//         // التأكد من أن الslug فريد
//         $slug = $baseSlug;
//         $count = 1;

//         // التحقق من وجود slug مكرر وإضافة رقم إذا لزم
//         while (static::where('slug', $slug)->where('id', '!=', $lecture->id)->exists()) {
//             $slug = $baseSlug . '-' . $count;
//             $count++;
//         }

//         return $slug;
//     }

//     /**
//      * Get the route key for the model.
//      */
//     public function getRouteKeyName()
//     {
//         return 'slug';
//     }

//     /**
//      * Get the group that owns the lecture.
//      */
//     public function group(): BelongsTo
//     {
//         return $this->belongsTo(Group::class);
//     }

//     public function schedule()
//     {
//         return $this->belongsTo(GroupSchedule::class);
//     }

//     /**
//      * Get the instructor that teaches the lecture.
//      */
//     public function instructor(): BelongsTo
//     {
//         return $this->belongsTo(User::class, 'instructor_id');
//     }

//     /**
//      * Get the user who created the lecture.
//      */
//     public function creator(): BelongsTo
//     {
//         return $this->belongsTo(User::class, 'created_by');
//     }

//     /**
//      * Get the user who updated the lecture.
//      */
//     public function updater(): BelongsTo
//     {
//         return $this->belongsTo(User::class, 'updated_by');
//     }

//     /**
//      * Get the instructor evaluations for the lecture.
//      */
//     public function instructorEvaluations()
//     {
//         return $this->hasMany(InstructorEvaluation::class);
//     }

//     /**
//      * Get the student evaluations for the lecture.
//      */
//     public function studentEvaluations()
//     {
//         return $this->hasMany(StudentEvaluation::class);
//     }

//     /**
//      * Get the duration of the lecture in minutes.
//      *
//      * @return int
//      */
//     public function getDurationInMinutesAttribute(): int
//     {
//         $start = $this->start_time;
//         $end = $this->end_time;

//         if ($start && $end) {
//             return $start->diffInMinutes($end);
//         }

//         return 0;
//     }

//     /**
//      * Get the formatted time range.
//      *
//      * @return string
//      */
//     public function getTimeRangeAttribute(): string
//     {
//         return $this->start_time->format('H:i') . ' - ' . $this->end_time->format('H:i');
//     }

//     /**
//      * Scope a query to only include past lectures.
//      *
//      * @param  \Illuminate\Database\Eloquent\Builder  $query
//      * @return \Illuminate\Database\Eloquent\Builder
//      */
//     public function scopePast($query)
//     {
//         return $query->where('date', '<', now())
//             ->orWhere('delivered', true)
//             ->orderBy('date', 'desc')
//             ->orderBy('start_time', 'desc');
//     }

//      // Scopes
//     public function scopeScheduled($query)
//     {
//         return $query->where('status', LectureStatus::Scheduled);
//     }

//     public function scopeDelivered($query)
//     {
//         return $query->where('status', LectureStatus::Delivered);
//     }

//     public function scopeCancelled($query)
//     {
//         return $query->where('status', LectureStatus::Cancelled);
//     }

//     public function scopeUpcoming($query)
//     {
//         return $query->where('date', '>=', now()->toDateString())
//             ->where('status', LectureStatus::Scheduled);
//     }

//     public function areEvaluationsOpen(): bool
//     {
//         return $this->delivered;
//     }

//     /**
//      * Check if instructor has evaluated all students in this lecture
//      */
//     public function isInstructorEvaluationComplete(): bool
//     {
//         $totalStudents = $this->group->activeMembers()->count();
//         $evaluatedStudents = $this->instructorEvaluations()->count();

//         return $totalStudents > 0 && $totalStudents === $evaluatedStudents;
//     }

//     /**
//      * Check if all students have evaluated the instructor for this lecture
//      */
//     public function isStudentEvaluationComplete(): bool
//     {
//         $totalStudents = $this->group->activeMembers()->count();
//         $evaluatedStudents = $this->studentEvaluations()
//             ->whereNotNull('clarity_score')
//             ->whereNotNull('engagement_score')
//             ->whereNotNull('time_management_score')
//             ->whereNotNull('overall_satisfaction')
//             ->count();

//         return $totalStudents > 0 && $totalStudents === $evaluatedStudents;
//     }

//     // Business Logic
//     public function markAsDelivered($topics = null)
//     {
//         return $this->update([
//             'status' => LectureStatus::Delivered,
//             'topics_covered' => $topics ?? $this->topics_covered,
//         ]);
//     }

//     public function cancel($reason = null)
//     {
//         return $this->update([
//             'status' => LectureStatus::Cancelled,
//             'notes' => $reason,
//         ]);
//     }

//     public function postpone($newDate, $newStartTime = null, $reason = null)
//     {
//         $data = [
//             'status' => LectureStatus::Postponed,
//             'date' => $newDate,
//             'notes' => $reason,
//         ];

//         if ($newStartTime) {
//             $data['start_time'] = $newStartTime;
//         }

//         return $this->update($data);
//     }

//     public function changeRoom($newRoom)
//     {
//         return $this->update([
//             'actual_room' => $newRoom,
//         ]);
//     }
    
//     // Accessors
//     public function getRoomAttribute()
//     {
//         // لو فيه قاعة فعلية (اتغيرت)، استخدمها، وإلا استخدم القاعة الأصلية
//         return $this->actual_room ?? ($this->schedule?->room);
//     }

//     public function getIsUpcomingAttribute()
//     {
//         return $this->date->isFuture() && $this->status === LectureStatus::Scheduled;
//     }

//     public function getIsPastAttribute()
//     {
//         return $this->date->isPast();
//     }

// }


namespace App\Models;

use App\Enums\LectureStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Lecture extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'group_id',
        'schedule_id',
        'lecture_number',
        'date',
        'start_time',
        'end_time',
        'instructor_id',
        'topics_covered',
        'status',
        'room',
        'actual_room',
        'meeting_link',
        'notes',
        'cancel_reason',
        'created_by',
        'updated_by',
        'slug',
    ];

    protected $casts = [
        'date' => 'date',
        'status' => LectureStatus::class,
    ];

    // ✅ Accessors للوقت
    public function getStartTimeAttribute($value)
    {
        return $value ? substr($value, 0, 5) : null;
    }

    public function getEndTimeAttribute($value)
    {
        return $value ? substr($value, 0, 5) : null;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (auth()->check()) {
                $model->created_by = auth()->id();
            }

            if (empty($model->slug)) {
                $model->slug = static::generateUniqueSlug($model);
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }

            if ($model->isDirty(['group_id', 'lecture_number', 'date'])) {
                $model->slug = static::generateUniqueSlug($model);
            }
        });
    }

    public static function generateUniqueSlug($lecture)
    {
        $group = $lecture->group;
        $lectureNumber = $lecture->lecture_number;
        $date = $lecture->date->format('Y-m-d');

        $baseSlug = Str::slug("{$group->code}-lecture-{$lectureNumber}-{$date}");

        $slug = $baseSlug;
        $count = 1;

        while (static::where('slug', $slug)->where('id', '!=', $lecture->id ?? 0)->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    // Relationships
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(GroupSchedule::class, 'schedule_id');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function instructorEvaluations()
    {
        return $this->hasMany(InstructorEvaluation::class);
    }

    public function studentEvaluations()
    {
        return $this->hasMany(StudentEvaluation::class);
    }

    // ✅ Accessors محسّنة
    public function getDurationInMinutesAttribute(): int
    {
        if ($this->start_time && $this->end_time) {
            $start = \Carbon\Carbon::parse($this->attributes['start_time']);
            $end = \Carbon\Carbon::parse($this->attributes['end_time']);
            return $start->diffInMinutes($end);
        }
        return 0;
    }

    public function getTimeRangeAttribute(): string
    {
        return ($this->start_time ?? '') . ' - ' . ($this->end_time ?? '');
    }

    // ✅ accessor جديد بدل getRoomAttribute
    public function getEffectiveRoomAttribute()
    {
        return $this->actual_room ?? $this->room ?? $this->schedule?->room;
    }

    public function getIsUpcomingAttribute()
    {
        return $this->date->isFuture() && $this->status === LectureStatus::Scheduled;
    }

    public function getIsPastAttribute()
    {
        return $this->date->isPast();
    }

    // Scopes
    public function scopePast($query)
    {
        return $query->where(function($q) {
            $q->where('date', '<', now())
              ->orWhere('status', LectureStatus::Delivered);
        })->orderBy('date', 'desc')->orderBy('start_time', 'desc');
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', LectureStatus::Scheduled);
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', LectureStatus::Delivered);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', LectureStatus::Cancelled);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->toDateString())
            ->where('status', LectureStatus::Scheduled);
    }

    // ✅ Business Logic محسّنة
    public function areEvaluationsOpen(): bool
    {
        return $this->status === LectureStatus::Delivered;
    }

    public function isInstructorEvaluationComplete(): bool
    {
        $totalStudents = $this->group->activeMembers()->count();
        $evaluatedStudents = $this->instructorEvaluations()->count();
        return $totalStudents > 0 && $totalStudents === $evaluatedStudents;
    }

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

    public function markAsDelivered($topics = null)
    {
        return $this->update([
            'status' => LectureStatus::Delivered,
            'topics_covered' => $topics ?? $this->topics_covered,
        ]);
    }

    public function cancel($reason = null)
    {
        return $this->update([
            'status' => LectureStatus::Cancelled,
            'cancel_reason' => $reason, // ✅ استخدم cancel_reason
        ]);
    }

    public function postpone($newDate, $newStartTime = null, $reason = null)
    {
        $data = [
            'status' => LectureStatus::Scheduled, // ✅ يرجع scheduled
            'date' => $newDate,
            'notes' => $reason ?? $this->notes,
        ];

        if ($newStartTime) {
            $data['start_time'] = $newStartTime;
        }

        return $this->update($data);
    }

    public function changeRoom($newRoom)
    {
        return $this->update([
            'actual_room' => $newRoom,
        ]);
    }
}