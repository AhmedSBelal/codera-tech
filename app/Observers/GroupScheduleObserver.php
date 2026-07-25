<?php

namespace App\Observers;

use App\Models\GroupSchedule;

class GroupScheduleObserver
{
    /**
     * Handle the GroupSchedule "created" event.
     */
    public function created(GroupSchedule $groupSchedule): void
    {
        $groupSchedule->syncLectures();
    }

    /**
     * Handle the GroupSchedule "updated" event.
     */
    public function updated(GroupSchedule $groupSchedule): void
    {
        if ($groupSchedule->isDirty(['day_of_week', 'start_time', 'end_time', 'room', 'online_link'])) {
            $groupSchedule->syncLectures();
        }
    }

    /**
     * Handle the GroupSchedule "deleted" event.
     */
    public function deleted(GroupSchedule $groupSchedule): void
    {
        $groupSchedule->syncLecturesExcluding($groupSchedule->id);
    }

    /**
     * Handle the GroupSchedule "restored" event.
     */
    public function restored(GroupSchedule $groupSchedule): void
    {
        //
    }

    /**
     * Handle the GroupSchedule "force deleted" event.
     */
    public function forceDeleted(GroupSchedule $groupSchedule): void
    {
        //
    }
}
