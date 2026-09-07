<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LectureAttendance extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'lecture_id',
        'student_id',
        'group_member_id',
        'status',
        'check_in_time',
        'check_out_time',
        'minutes_late',
        'notes',
        'marked_by',
    ];

    protected $casts = [
        'status' => AttendanceStatus::class,
        'minutes_late' => 'integer',
    ];

    // ════════════════════════════════════════════════════
    // Relationships
    // ════════════════════════════════════════════════════

    public function lecture()
    {
        return $this->belongsTo(Lecture::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function groupMember()
    {
        return $this->belongsTo(GroupMember::class);
    }

    public function markedByUser()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }

    // ════════════════════════════════════════════════════
    // Scopes
    // ════════════════════════════════════════════════════

    public function scopePresent($query)
    {
        return $query->where('status', AttendanceStatus::Present);
    }

    public function scopeAbsent($query)
    {
        return $query->where('status', AttendanceStatus::Absent);
    }

    public function scopeLate($query)
    {
        return $query->where('status', AttendanceStatus::Late);
    }

    public function scopeExcused($query)
    {
        return $query->where('status', AttendanceStatus::Excused);
    }

    public function scopeForLecture($query, $lectureId)
    {
        return $query->where('lecture_id', $lectureId);
    }

    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    // ════════════════════════════════════════════════════
    // Business Logic Methods
    // ════════════════════════════════════════════════════

    public function markPresent($checkInTime = null, $notes = null)
    {
        return $this->update([
            'status' => AttendanceStatus::Present,
            'check_in_time' => $checkInTime,
            'minutes_late' => 0,
            'notes' => $notes ?? $this->notes,
            'marked_by' => auth()->id(),
        ]);
    }

    public function markLate($minutesLate, $checkInTime = null, $notes = null)
    {
        return $this->update([
            'status' => AttendanceStatus::Late,
            'minutes_late' => $minutesLate,
            'check_in_time' => $checkInTime,
            'notes' => $notes ?? $this->notes,
            'marked_by' => auth()->id(),
        ]);
    }

    public function markAbsent($notes = null)
    {
        return $this->update([
            'status' => AttendanceStatus::Absent,
            'check_in_time' => null,
            'check_out_time' => null,
            'minutes_late' => 0,
            'notes' => $notes ?? $this->notes,
            'marked_by' => auth()->id(),
        ]);
    }

    public function markExcused($notes = null)
    {
        return $this->update([
            'status' => AttendanceStatus::Excused,
            'notes' => $notes ?? $this->notes,
            'marked_by' => auth()->id(),
        ]);
    }

    // ════════════════════════════════════════════════════
    // Accessors
    // ════════════════════════════════════════════════════

    public function getIsPresentAttribute(): bool
    {
        return $this->status === AttendanceStatus::Present;
    }

    public function getIsAbsentAttribute(): bool
    {
        return $this->status === AttendanceStatus::Absent;
    }

    public function getIsLateAttribute(): bool
    {
        return $this->status === AttendanceStatus::Late;
    }

    public function getIsExcusedAttribute(): bool
    {
        return $this->status === AttendanceStatus::Excused;
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status->badge();
    }
}
