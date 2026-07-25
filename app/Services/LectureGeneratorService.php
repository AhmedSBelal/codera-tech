<?php

namespace App\Services;

use App\Enums\LectureStatus;
use App\Models\Group;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class LectureGeneratorService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private Group $group)
    {
        //
    }

    public function syncFutureLectures(?int $excludingScheduleId = null): void
    {
        $today = Carbon::today();

        DB::transaction(function () use ($today, $excludingScheduleId) {
            $this->clearFutureAutoLectures($today);
            $this->generateFutureLectures($today, $excludingScheduleId);
        });
    }

    private function clearFutureAutoLectures(Carbon $today): void
    {
        $this->group->lectures()
            ->where('date', '>=', $today->toDateString())
            ->where('status', LectureStatus::Scheduled)
            ->where('is_manual', false) // 👈 بدل whereNotNull('schedule_id')
            ->forceDelete();
    }

    private function generateFutureLectures(Carbon $today, ?int $excludingScheduleId = null): void
    {
        $group = $this->group;
        $schedules = $this->group->schedules
        ->when($excludingScheduleId, fn ($q) => $q->reject(fn ($s) => $s->id === $excludingScheduleId));


        if ($schedules->isEmpty()) {
            return;
        }

        $totalLecturesNeeded = (int) $group->course->lectures_count;
        $existingLecturesCount = $group->lectures()->count(); // موجود فعلاً (ماضي + مستقبل بعد التنضيف)
        $lecturesToGenerate = $totalLecturesNeeded - $existingLecturesCount;

        Log::debug($lecturesToGenerate);

        if ($lecturesToGenerate <= 0) {
            return; // العدد المطلوب خلص أو اتخطى، مفيش داعي نولّد
        }

        $startDate = $group->start_date && $group->start_date->gt($today)
            ? $group->start_date->copy()->startOfDay()
            : $today->copy()->startOfDay();

        $endDate = $group->end_date
            ? $group->end_date->copy()->endOfDay()
            : $startDate->copy()->addYear();

        $currentLectureNumber = (int) ($group->lectures()->withTrashed()->max('lecture_number') ?? 0);
        $currentDate = $startDate->copy();
        $generatedCount = 0; // 👈 العداد الحقيقي بتاع المحاضرات اللي اتعملت فعلاً

        while ($currentDate->lte($endDate) && $generatedCount < $lecturesToGenerate) {
            foreach ($schedules as $schedule) {
                if ((int) $currentDate->dayOfWeek !== (int) $schedule->day_of_week) {
                    continue;
                }

                $exists = $group->lectures()
                    ->where('date', $currentDate->toDateString())
                    ->exists();

                if ($exists) {
                    continue;
                }

                $currentLectureNumber++;

                $startTime = Carbon::parse($schedule->start_time);
                $endTime = Carbon::parse($schedule->end_time);

                $group->lectures()->create([
                    'slug' => Str::uuid(),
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
                    break 2; // خلصنا العدد المطلوب، اطلع من اللفتين
                }
            }

            $currentDate->addDay();
        }
    }

}
