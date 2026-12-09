<?php

namespace App\Services;

use App\Enums\LectureStatus;
use App\Models\Lecture;
use App\Models\StudentEvaluation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LectureDeliveryService
{
    /**
     * تسليم المحاضرة. مين اللي ضغط الزر مش مهم (مدير فرع / موظف / مدرّس)،
     * المهم إن المدرّس الفعلي للمحاضرة يكون معروف.
     *
     * @throws \DomainException
     */
    public function deliver(Lecture $lecture): Lecture
    {
        return DB::transaction(function () use ($lecture) {
            $lecture = Lecture::whereKey($lecture->id)->lockForUpdate()->firstOrFail();

            if (in_array($lecture->status, [LectureStatus::Delivered, LectureStatus::Cancelled], true)) {
                throw new \DomainException(__('dashboard.lectures.controller.lecture_cannot_be_delivered'));
            }

            if (! $lecture->instructor_id) {
                throw new \DomainException(__('dashboard.lectures.controller.instructor_required_for_delivery'));
            }

            $lecture->status = LectureStatus::Delivered;
            $lecture->save();

            // tokens تقييم الطلاب للمدرّس (idempotent)
            foreach ($lecture->group->activeMembers()->get() as $member) {
                StudentEvaluation::firstOrCreate(
                    ['lecture_id' => $lecture->id, 'student_id' => $member->student_id],
                    [
                        'instructor_id'    => $lecture->instructor_id,
                        'evaluation_token' => Str::random(60),
                        'token_expires_at' => now()->addDays(7),
                    ]
                );
            }

            return $lecture;
        });
    }
}