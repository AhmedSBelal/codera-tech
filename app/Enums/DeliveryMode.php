<?php

declare(strict_types=1);

namespace App\Enums;

enum DeliveryMode: string
{
    case Online = 'online';
    case Offline = 'offline';
    case Hybrid = 'hybrid';

    /**
     * الترجمة لكل حالة
     */
    public function label(): string
    {
        return match ($this) {
            self::Online => __('enums.delivery-modes.online'),
            self::Offline => __('enums.delivery-modes.offline'),
            self::Hybrid => __('enums.delivery-modes.hybrid'),
        };
    }

    /**
     * اللون لكل حالة
     */
    public function color(): string
    {
        return match ($this) {
            self::Online => 'primary',
            self::Offline => 'warning',
            self::Hybrid => 'purple',
        };
    }

    /**
     * الأيقونة لكل حالة
     */
    public function icon(): string
    {
        return match ($this) {
            self::Online => 'world',
            self::Offline => 'building',
            self::Hybrid => 'device-laptop',
        };
    }

    /**
     * جميع القيم كـ array
     */
    public static function values(): array
    {
        return array_map(static fn (self $mode): string => $mode->value, self::cases());
    }

    /**
     * Badge HTML جاهز للاستخدام في الـ Blade
     */
    public function badge(): string
    {
        return '<span class="badge bg-' . $this->color() . '-lt text-' . $this->color() . '">' .
               '<i class="ti ti-' . $this->icon() . ' me-1"></i>' .
               $this->label() .
               '</span>';
    }
}