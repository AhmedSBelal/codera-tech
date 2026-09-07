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

    // private function generateFutureLectures(Carbon $today, ?int $excludingScheduleId = null): void
    // {
    //     $group = $this->group;
    //     $schedules = $this->group->schedules
    //     ->when($excludingScheduleId, fn ($q) => $q->reject(fn ($s) => $s->id === $excludingScheduleId));


    //     if ($schedules->isEmpty()) {
    //         return;
    //     }

    //     $totalLecturesNeeded = (int) $group->course->lectures_count;
    //     $existingLecturesCount = $group->lectures()->count(); // موجود فعلاً (ماضي + مستقبل بعد التنضيف)
    //     $lecturesToGenerate = $totalLecturesNeeded - $existingLecturesCount;

    //     if ($lecturesToGenerate <= 0) {
    //         return; // العدد المطلوب خلص أو اتخطى، مفيش داعي نولّد
    //     }

    //     $startDate = $group->start_date && $group->start_date->gt($today)
    //         ? $group->start_date->copy()->startOfDay()
    //         : $today->copy()->startOfDay();

    //     $endDate = $group->end_date
    //         ? $group->end_date->copy()->endOfDay()
    //         : $startDate->copy()->addYear();

    //     $currentLectureNumber = (int) ($group->lectures()->withTrashed()->max('lecture_number') ?? 0);
    //     $currentDate = $startDate->copy();
    //     $generatedCount = 0;

    //     while ($currentDate->lte($endDate) && $generatedCount < $lecturesToGenerate) {
    //         foreach ($schedules as $schedule) {
    //             if ((int) $currentDate->dayOfWeek !== (int) $schedule->day_of_week) {
    //                 continue;
    //             }

    //             $exists = $group->lectures()
    //                 ->where('date', $currentDate->toDateString())
    //                 ->exists();

    //             if ($exists) {
    //                 continue;
    //             }

    //             $currentLectureNumber++;

    //             $startTime = Carbon::parse($schedule->start_time);
    //             $endTime = Carbon::parse($schedule->end_time);

    //             $group->lectures()->create([
    //                 'slug' => Str::uuid(),
    //                 'schedule_id' => $schedule->id,
    //                 'lecture_number' => $currentLectureNumber,
    //                 'date' => $currentDate->toDateString(),
    //                 'start_time' => $startTime->format('H:i'),
    //                 'end_time' => $endTime->format('H:i'),
    //                 'instructor_id' => $group->assigned_instructor_id,
    //                 'room' => $schedule->room,
    //                 'meeting_link' => $schedule->online_link,
    //                 'status' => LectureStatus::Scheduled,
    //                 'created_by' => auth()->id(),
    //             ]);

    //             $generatedCount++;

    //             if ($generatedCount >= $lecturesToGenerate) {
    //                 break 2; // خلصنا العدد المطلوب، اطلع من اللفتين
    //             }
    //         }

    //         $currentDate->addDay();
    //     }
    // }

    private function generateFutureLectures(Carbon $today, ?int $excludingScheduleId = null): void
    {
        $group = $this->group;
        $schedules = $this->group->schedules
            ->when($excludingScheduleId, fn ($q) => $q->reject(fn ($s) => $s->id === $excludingScheduleId));

        if ($schedules->isEmpty()) {
            return;
        }

        $totalLecturesNeeded = (int) $group->course->lectures_count;
        $existingLecturesCount = $group->lectures()->count(); 
        $lecturesToGenerate = max(0, $totalLecturesNeeded - $existingLecturesCount);

        if ($lecturesToGenerate <= 0) {
            return;
        }

        $startDate = $group->start_date && $group->start_date->gt($today)
            ? $group->start_date->copy()->startOfDay()
            : $today->copy()->startOfDay();

        $endDate = $group->end_date
            ? $group->end_date->copy()->endOfDay()
            : $startDate->copy()->addYear();

        // ✅ تحسين جذري: جلب جميع تواريخ المحاضرات الموجودة مسبقاً في استعلام واحد فقط
        $existingLectureDates = $group->lectures()
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->pluck('date')
            ->toArray();

        $currentLectureNumber = (int) ($group->lectures()->withTrashed()->max('lecture_number') ?? 0);
        $currentDate = $startDate->copy();
        $generatedCount = 0;

        while ($currentDate->lte($endDate) && $generatedCount < $lecturesToGenerate) {
            foreach ($schedules as $schedule) {
                if ((int) $currentDate->dayOfWeek !== (int) $schedule->day_of_week) {
                    continue;
                }

                $dateString = $currentDate->toDateString();

                // ✅ التحقق من المصفوفة بدلاً من استعلام قاعدة البيانات (أسرع بمراحل)
                if (in_array($dateString, $existingLectureDates)) {
                    // إذا كانت موجودة ومولدة أوتوماتيكياً، نقوم بتحديثها لضمان تطابق الأوقات
                    $existingLecture = $group->lectures()->where('date', $dateString)->first();
                    if ($existingLecture && !$existingLecture->is_manual) {
                        $existingLecture->update([
                            'start_time' => Carbon::parse($schedule->start_time)->format('H:i'),
                            'end_time' => Carbon::parse($schedule->end_time)->format('H:i'),
                            'room' => $schedule->room,
                            'meeting_link' => $schedule->online_link,
                        ]);
                    }
                    continue; 
                }

                // إنشاء المحاضرة الجديدة
                $currentLectureNumber++;
                $group->lectures()->create([
                    'slug' => Str::uuid(),
                    'schedule_id' => $schedule->id,
                    'lecture_number' => $currentLectureNumber,
                    'date' => $dateString,
                    'start_time' => Carbon::parse($schedule->start_time)->format('H:i'),
                    'end_time' => Carbon::parse($schedule->end_time)->format('H:i'),
                    'instructor_id' => $group->assigned_instructor_id,
                    'room' => $schedule->room,
                    'meeting_link' => $schedule->online_link,
                    'status' => \App\Enums\LectureStatus::Scheduled,
                    'is_manual' => false,
                    'created_by' => auth()->id(),
                ]);

                // إضافة التاريخ الجديد للمصفوفة حتى لا نكرره في نفس دورة التنفيذ
                $existingLectureDates[] = $dateString;
                $generatedCount++;

                if ($generatedCount >= $lecturesToGenerate) {
                    break 2; 
                }
            }

            $currentDate->addDay();
        }
    }

}
