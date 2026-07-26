<?php

declare(strict_types=1);

namespace App\Enums;

enum GroupStatus: string
{
    case Active = 'active';
    case Planned = 'planned';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case OnHold = 'on-hold';
    case Postponed = 'postponed';

    /**
     * الترجمة لكل حالة
     */
    public function label(): string
    {
        return match ($this) {
            self::Active => __('enums.group-status.active'),
            self::Planned => __('enums.group-status.planned'),
            self::Completed => __('enums.group-status.completed'),
            self::Cancelled => __('enums.group-status.cancelled'),
            self::OnHold => __('enums.group-status.on_hold'),
            self::Postponed => __('enums.group-status.postponed')
        };
    }

    /**
     * اللون لكل حالة
     */
    public function color(): string
    {
        return match ($this) {
            self::Active => 'success',
            self::Planned => 'primary',
            self::Completed => 'teal',
            self::Cancelled => 'danger',
            self::Postponed => 'warning',
        };
    }

    /**
     * الأيقونة لكل حالة
     */
    public function icon(): string
    {
        return match ($this) {
            self::Active => 'check',
            self::Planned => 'calendar-event',
            self::Completed => 'trophy',
            self::Cancelled => 'x',
            self::Postponed => 'pause',
        };
    }

    /**
     * جميع القيم كـ array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Badge HTML جاهز للاستخدام في الـ Blade
     */
    public function badge(): string
    {
        return '<span class="badge badge-sm bg-' . $this->color() . '-lt text-' . $this->color() . '">' .
               '<i class="ti ti-' . $this->icon() . ' me-1"></i>' .
               $this->label() .
               '</span>';
    }
}