<?php

namespace App\Models;

use App\Enums\LectureStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public function generateLectures(): int
    {
        $group = $this->group;

        if (!$group->course || !$group->course->lectures_count) {
            return 0;
        }

        $totalLecturesNeeded = (int) $group->course->lectures_count;
        $lectureDuration = (float) ($group->course->lecture_duration_hours ?? 1);

        // ✅ 1. نحذف المحاضرات الـ scheduled بس (الـ delivered مش بتتمس)
        $group->lectures()
            ->where('status', LectureStatus::Scheduled)
            ->delete();

        // ✅ 2. نجيب كل الـ schedules الحالية (بعد الحذف/الإضافة/التعديل)
        $schedules = $group->schedules()->orderBy('day_of_week')->get();

        if ($schedules->isEmpty()) {
            return 0;
        }

        // ✅ 3. نبدأ من أقصى lecture_number موجود (بما فيهم الـ delivered)
        $currentLectureNumber = (int) ($group->lectures()->withTrashed()->max('lecture_number') ?? 0);

        // ✅ 4. نحسب عدد المحاضرات اللي محتاجين نولدها
        $existingLecturesCount = $group->lectures()->count();
        $lecturesToGenerate = $totalLecturesNeeded - $existingLecturesCount;

        if ($lecturesToGenerate <= 0) {
            return 0;
        }

        // ✅ 5. نلف على الأيام من تاريخ البداية لنهاية الكورس
        $startDate = $group->start_date->copy()->startOfDay();
        $endDate = $group->end_date
            ? $group->end_date->copy()->endOfDay()
            : $startDate->copy()->addYear();

        $currentDate = $startDate->copy();
        $generatedCount = 0;

        while ($currentDate->lte($endDate) && $generatedCount < $lecturesToGenerate) {
            foreach ($schedules as $schedule) {
                if ($currentDate->dayOfWeek === $schedule->day_of_week) {
                    // ✅ 6. نتأكد إن مفيش محاضرة في التاريخ ده (delivered أو scheduled)
                    $exists = $group->lectures()
                        ->where('date', $currentDate->toDateString())
                        ->exists();

                    if (!$exists) {
                        $currentLectureNumber++;

                        $startTime = Carbon::parse($schedule->attributes['start_time']);
                        $endTime = $startTime->copy()->addHours($lectureDuration);

                        if ($endTime->format('H:i') < $startTime->format('H:i')) {
                            $endTime = Carbon::parse('23:59');
                        }

                        $group->lectures()->create([
                            'schedule_id' => $schedule->id,
                            'lecture_number' => $currentLectureNumber,
                            'date' => $currentDate->toDateString(),
                            'start_time' => $startTime->format('H:i'),
                            'end_time' => $endTime->format('H:i'),
                            'instructor_id' => $group->assigned_instructor_id,
                            'room' => $schedule->room,
                            'meeting_link' => $schedule->online_link,
                            'status' => LectureStatus::Scheduled,
                            'created_by' => auth()->id(),
                        ]);

                        $generatedCount++;

                        if ($generatedCount >= $lecturesToGenerate) {
                            break 2;
                        }
                    }
                }
            }

            $currentDate->addDay();
        }

        return $generatedCount;
    }

    /**
     * تحديث المحاضرات المرتبطة بالـ schedule ده
     */
    public function updateRelatedLectures(): int
    {
        // $updatedCount = 0;

        // // ✅ نحول القيمة لـ float
        // $lectureDuration = (float) ($this->group->course->lecture_duration_hours ?? 1);

        // $lectures = $this->lectures()
        //     ->where('status', \App\Enums\LectureStatus::Scheduled)
        //     ->get();

        // foreach ($lectures as $lecture) {
        //     $startTime = Carbon::parse($this->attributes['start_time']);
        //     $endTime = $startTime->copy()->addHours($lectureDuration);

        //     if ($endTime->format('H:i') < $startTime->format('H:i')) {
        //         $endTime = Carbon::parse('23:59');
        //     }

        //     $lecture->update([
        //         'start_time' => $startTime->format('H:i'),
        //         'end_time' => $endTime->format('H:i'),
        //         'room' => $this->room,
        //         'meeting_link' => $this->online_link,
        //         'updated_by' => auth()->id(),
        //     ]);

        //     $updatedCount++;
        // }

        // return $updatedCount;
        return $this->generateLectures();
    }

    /**
     * حذف المحاضرات المرتبطة بالـ schedule ده (اللي لسه ما اتشرحتش)
     */
    public function deleteRelatedLectures(): int
    {
        return $this->generateLectures();
        return $this->lectures()
            ->where('status', LectureStatus::Scheduled)
            ->delete();
    }

    // End of Business logic methods
}