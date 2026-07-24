<?php

namespace App\Observers;

use App\Enums\LectureStatus;
use App\Models\Lecture;

class LectureObserver
{
    /**
     * Handle the Lecture "created" event.
     */
    public function created(Lecture $lecture): void
    {
        // ✅ لما تتعمل محاضرة جديدة، نولّد سجلات الحضور
        $lecture->generateAttendanceRecords();

        // ✅ نولّد سجلات التقييم للطلاب
        $this->generateStudentEvaluations($lecture);
    }

    /**
     * Handle the Lecture "updated" event.
     */
    public function updated(Lecture $lecture): void
    {
        // لو المحاضرة بقت delivered، نتأكد إن سجلات الحضور موجودة
        if ($lecture->isDirty('status') && $lecture->status === LectureStatus::Delivered) {
            if ($lecture->attendances()->count() === 0) {
                $lecture->generateAttendanceRecords();
            }
        }
    }

    /**
     * Handle the Lecture "deleted" event.
     */
    public function deleted(Lecture $lecture): void
    {
        //
    }

    /**
     * Handle the Lecture "restored" event.
     */
    public function restored(Lecture $lecture): void
    {
        //
    }

    /**
     * Handle the Lecture "force deleted" event.
     */
    public function forceDeleted(Lecture $lecture): void
    {
        //
    }

    /**
     * ✅ توليد سجلات التقييم للطلاب
     */
    private function generateStudentEvaluations(Lecture $lecture): void
    {
        // لو مفيش مدرب، ما نولّدش تقييمات
        if (!$lecture->instructor_id) {
            return;
        }

        $activeMembers = $lecture->group->activeMembers()->with('student')->get();

        foreach ($activeMembers as $member) {
            // نتأكد إن التقييم مش موجود بالفعل
            $exists = $lecture->studentEvaluations()
                ->where('student_id', $member->student_id)
                ->exists();

            if (!$exists && $member->student) {
                $lecture->studentEvaluations()->create([
                    'student_id' => $member->student_id,
                    'instructor_id' => $lecture->instructor_id,
                ]);
            }
        }
    }


}
