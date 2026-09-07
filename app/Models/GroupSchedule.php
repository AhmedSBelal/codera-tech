<?php

namespace App\Models;

use App\Enums\LectureStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Services\LectureGeneratorService;

class GroupSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'day_of_week',
        'start_time',
        'end_time',
        'room',
        'online_link',
    ];

    protected $casts = [
        'start_time' => 'datetime:H:i:s',
        'end_time' => 'datetime:H:i:s',
        'day_of_week' => 'integer',
    ];

    // Relationships
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function lectures()
    {
        return $this->hasMany(Lecture::class, 'schedule_id');
    }
    // End Of Relationships

    // Accessors
    public function getDayNameAttribute()
    {
        return match ($this->day_of_week) {
            0 => __('dashboard.groups.group-schedule.days.sunday'),
            1 => __('dashboard.groups.group-schedule.days.monday'),
            2 => __('dashboard.groups.group-schedule.days.tuesday'),
            3 => __('dashboard.groups.group-schedule.days.wednesday'),
            4 => __('dashboard.groups.group-schedule.days.thursday'),
            5 => __('dashboard.groups.group-schedule.days.friday'),
            6 => __('dashboard.groups.group-schedule.days.saturday'),
            default => __('dashboard.groups.group-schedule.days.unknown'),
        };
    }

    public function getTimeRangeAttribute()
    {
        return $this->start_time . ' - ' . $this->end_time;
    }

    public function getDurationInMinutesAttribute()
    {
        $start = \Carbon\Carbon::parse($this->attributes['start_time']);
        $end = \Carbon\Carbon::parse($this->attributes['end_time']);
        return $start->diffInMinutes($end);
    }

    public function getIsOnlineAttribute()
    {
        return !empty($this->online_link);
    }

    public function getIsOfflineAttribute()
    {
        return !empty($this->room);
    }

    public function getStartTimeAttribute($value)
    {
        return $value ? substr($value, 0, 5) : null;
    }

    public function getEndTimeAttribute($value)
    {
        return $value ? substr($value, 0, 5) : null;
    }
    // End Of Accessors


    // Scopes
    public function scopeByDay(Builder $query, int $dayOfWeek): Builder
    {
        return $query->where('day_of_week', $dayOfWeek);
    }

    public function scopeByGroup(Builder $query, $groupId): Builder
    {
        return $query->where('group_id', $groupId);
    }

    public function scopeOnline(Builder $query): Builder
    {
        return $query->whereNotNull('online_link');
    }

    public function scopeOffline(Builder $query): Builder
    {
        return $query->whereNotNull('room');
    }

    // Business logic methods
    public function getNextOccurrence($fromDate = null): Carbon
    {
        $fromDate = $fromDate ?: Carbon::now();
        $daysToAdd = ($this->day_of_week - $fromDate->dayOfWeek + 7) % 7;

        $nextDate = $fromDate->copy()->addDays($daysToAdd);
        $nextDate->setTimeFromTimeString($this->start_time->format('H:i:s'));

        return $nextDate;
    }

    public function getPreviousOccurrence($fromDate = null): Carbon
    {
        $fromDate = $fromDate ?: Carbon::now();
        $daysToSubtract = ($fromDate->dayOfWeek - $this->day_of_week + 7) % 7;

        $previousDate = $fromDate->copy()->subDays($daysToSubtract);
        $previousDate->setTimeFromTimeString($this->start_time->format('H:i:s'));

        return $previousDate;
    }

    public function isTimeConflictWith(GroupSchedule $other): bool
    {
        // Different days don't conflict
        if ($this->day_of_week !== $other->day_of_week) {
            return false;
        }

        // Check if time ranges overlap
        return $this->start_time < $other->end_time && $this->end_time > $other->start_time;
    }

    /**
     * تحديث المحاضرات المرتبطة بالـ schedule ده
     */

    public function syncLectures(): void
    {
        app(LectureGeneratorService::class, ['group' => $this->group])->syncFutureLectures();
    }

    // app/Models/GroupSchedule.php

    public function syncLecturesExcluding(?int $excludingScheduleId = null): void
    {
        app(LectureGeneratorService::class, ['group' => $this->group])
            ->syncFutureLectures($excludingScheduleId);
    }

    public function updateRelatedLectures(): int
    {
        return $this->generateLectures();
    }

    /**
     * حذف المحاضرات المرتبطة بالـ schedule ده (اللي لسه ما اتشرحتش)
     */
    public function deleteRelatedLectures(): int
    {
        return $this->generateLectures();
    }

    // End of Business logic methods
}