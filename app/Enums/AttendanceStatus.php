<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case Present = 'present';
    case Absent = 'absent';
    case Late = 'late';
    case Excused = 'excused';


    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::Present => __('enums.attendance-statuses.present'),
            self::Absent => __('enums.attendance-statuses.absent'),
            self::Late => __('enums.attendance-statuses.late'),
            self::Excused => __('enums.attendance-statuses.excused'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Present => 'success',
            self::Absent => 'danger',
            self::Late => 'warning',
            self::Excused => 'info',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Present => 'circle-check',
            self::Absent => 'circle-x',
            self::Late => 'clock',
            self::Excused => 'shield-check',
        };
    }

    public function badge(): string
    {
        return '<span class="badge bg-' . $this->color() . '-lt text-' . $this->color() . '">' .
               '<i class="ti ti-' . $this->icon() . ' me-1"></i>' .
               $this->label() .
               '</span>';
    }
}