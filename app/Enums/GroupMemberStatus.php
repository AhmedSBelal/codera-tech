<?php

namespace App\Enums;

enum GroupMemberStatus: string
{
    case Active = 'active';
    case Left = 'left';
    case Completed = 'completed';
    case Suspended = 'suspended';
    case Pending = 'pending';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    // ✅ الألوان لكل حالة
    public function color(): string
    {
        return match ($this) {
            self::Active => 'success',
            self::Left => 'secondary',
            self::Completed => 'info',
            self::Suspended => 'warning',
            self::Pending => 'primary',
        };
    }

    // ✅ الأيقونات لكل حالة
    public function icon(): string
    {
        return match ($this) {
            self::Active => 'circle-check',
            self::Left => 'circle-x',
            self::Completed => 'award',
            self::Suspended => 'pause',
            self::Pending => 'clock',
        };
    }

    // ✅ الترجمة لكل حالة
    public function label(): string
    {
        return match ($this) {
            self::Active => __('enums.group-member-status.active'),
            self::Left => __('enums.group-member-status.left'),
            self::Completed => __('enums.group-member-status.completed'),
            self::Suspended => __('enums.group-member-status.suspended'),
            self::Pending => __('enums.group-member-status.pending'),
        };
    }

    // ✅ Badge HTML جاهز للاستخدام في الـ Blade
    public function badge(): string
    {
        return '<span class="badge bg-' . $this->color() . '-lt text-' . $this->color() . '">' .
               '<i class="ti ti-' . $this->icon() . ' me-1"></i>' .
               $this->label() .
               '</span>';
    }
}