<?php

namespace App\Enums;

enum LectureStatus: string
{
    case Scheduled = 'scheduled';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';
    case Postponed = 'postponed';
    case InProgress = 'in_progress'; // New status for lectures that are currently in progress


    public function label(): string
    {
        return match ($this) {
            self::Scheduled => __('enums.lectures-statuses.scheduled'),
            self::Delivered => __('enums.lectures-statuses.delivered'),
            self::Cancelled => __('enums.lectures-statuses.cancelled'),
            self::Postponed => __('enums.lectures-statuses.postponed'),
            self::InProgress => __('enums.lectures-statuses.in_progress'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Scheduled => 'primary',
            self::Delivered => 'success',
            self::Cancelled => 'danger',
            self::Postponed => 'warning',
            self::InProgress => 'info',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Scheduled => 'calendar-event',
            self::Delivered => 'circle-check',
            self::Cancelled => 'circle-x',
            self::Postponed => 'clock-pause',
            self::InProgress => 'play-circle',
        };
    }
}