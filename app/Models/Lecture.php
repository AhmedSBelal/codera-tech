<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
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
        'is_manual',
    ];

    protected $casts = [
        'date' => 'date',
        'status' => LectureStatus::class,
        'is_manual' => 'boolean',
    ];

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
        });
    }

    // ✅ Accessors للوقت
    public function getStartTimeAttribute($value)
    {
        return $value ? substr($value, 0, 5) : null;
    }

    public function getEndTimeAttribute($value)
    {
        return $value ? substr($value, 0, 5) : null;
    }

    public static function generateUniqueSlug($lecture)
    {
        $group = $lecture->group;
        $lectureNumber = $lecture->lecture_number;
        $date = $lecture->date->format('Y-m-d');

        $baseSlug = Str::slug("{$group->code}-lecture-{$lectureNumber}-{$date}");

        $slug = $baseSlug;
        $count = 1;

        while (static::withTrashed()->where('slug', $slug)->where('id', '!=', $lecture->id ?? 0)->exists()) {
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
        return $this->belongsTo(Group::class)->withTrashed();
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

    public function attendances()
    {
        return $this->hasMany(LectureAttendance::class);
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
        return $query->where(function ($q) {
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

    public function hasRecords(): bool
    {
        return $this->status === LectureStatus::Delivered
            || $this->attendances()->exists()
            || $this->instructorEvaluations()->exists()
            || $this->studentEvaluations()->exists();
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

    public function generateAttendanceRecords(): int
    {
        if ($this->status !== LectureStatus::Delivered) {
            return 0;
        }
        $activeMembers = $this->group->activeMembers()->with('student')->get();
        $createdCount = 0;

        foreach ($activeMembers as $member) {
            if (!$member->student) {
                continue;
            }

            // نتأكد إن السجل مش موجود بالفعل
            $exists = $this->attendances()
                ->where('student_id', $member->student_id)
                ->exists();

            if (!$exists) {
                $this->attendances()->create([
                    'student_id' => $member->student_id,
                    'group_member_id' => $member->id,
                    'status' => AttendanceStatus::Absent, // الافتراضي غياب
                    'marked_by' => auth()->id(),
                ]);
                $createdCount++;
            }
        }

        return $createdCount;
    }

    /**
     * تسجيل حضور جماعي
     */
    public function markAttendance(array $attendanceData): int
    {
        $markedCount = 0;

        foreach ($attendanceData as $data) {
            $attendance = $this->attendances()
                ->where('student_id', $data['student_id'])
                ->first();

            if ($attendance) {
                $status = AttendanceStatus::from($data['status']);

                switch ($status) {
                    case AttendanceStatus::Present:
                        $attendance->markPresent($data['check_in_time'] ?? null, $data['notes'] ?? null);
                        break;
                    case AttendanceStatus::Late:
                        $attendance->markLate(
                            $data['minutes_late'] ?? 0,
                            $data['check_in_time'] ?? null,
                            $data['notes'] ?? null
                        );
                        break;
                    case AttendanceStatus::Excused:
                        $attendance->markExcused($data['notes'] ?? null);
                        break;
                    case AttendanceStatus::Absent:
                        $attendance->markAbsent($data['notes'] ?? null);
                        break;
                }
                $markedCount++;
            }
        }

        return $markedCount;
    }

    /**
     * إحصائيات الحضور
     */
    public function getAttendanceStatsAttribute(): array
    {
        $records = $this->relationLoaded('attendances')
            ? $this->attendances
            : $this->attendances()->get();

        $total = $records->count();
        $present = $records->where('status', AttendanceStatus::Present)->count();
        $late = $records->where('status', AttendanceStatus::Late)->count();

        return [
            'total' => $total,
            'present' => $present,
            'absent' => $records->where('status', AttendanceStatus::Absent)->count(),
            'late' => $late,
            'excused' => $records->where('status', AttendanceStatus::Excused)->count(),
            // نفس تعريف GroupMember::attendance_rate (حاضر + متأخر)
            'attendance_rate' => $total > 0 ? round((($present + $late) / $total) * 100, 1) : 0,
        ];
    }
}
