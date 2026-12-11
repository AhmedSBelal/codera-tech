<?php

namespace App\Enums;

enum GroupMemberStatus: string
{
    case Active = 'active';
    case Left = 'left';
    case Completed = 'completed';
    case Suspended = 'suspended';
    case Pending = 'pending';
    case Transferred = 'transferred';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * الحالات اللي بتشغل مكان في الجروب (ومطابقة للـ generated column
     * active_student_key في الـ migration — لو غيرت هنا غيّر هناك).
     */
    public static function occupyingValues(): array
    {
        return [self::Active->value, self::Suspended->value, self::Pending->value];
    }

    /**
     * الحالات اللي بتدخل في الإحصائيات المالية للجروب.
     */
    public static function financialValues(): array
    {
        return [self::Active->value, self::Suspended->value, self::Completed->value, self::Transferred->value];
    }

    public function isTransferable(): bool
    {
        return in_array($this, [self::Active, self::Suspended], true);
    }

    public function color(): string
    {
        return match ($this) {
            self::Active => 'success',
            self::Left => 'secondary',
            self::Completed => 'info',
            self::Suspended => 'warning',
            self::Pending => 'primary',
            self::Transferred => 'purple',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Active => 'circle-check',
            self::Left => 'circle-x',
            self::Completed => 'award',
            self::Suspended => 'pause',
            self::Pending => 'clock',
            self::Transferred => 'arrows-exchange',
        };
    }

    public function label(): string
    {
        return __('enums.group-member-status.' . $this->value);
    }

    public function badge(): string
    {
        return '<span class="badge bg-' . $this->color() . '-lt text-' . $this->color() . '">' .
            '<i class="ti ti-' . $this->icon() . ' me-1"></i>' .
            e($this->label()) .
            '</span>';
    }
}