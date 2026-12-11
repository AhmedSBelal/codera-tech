<?php

namespace App\Enums;

enum InstallmentStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case OVERDUE = 'overdue';
    case PartiallyPaid = 'partially_paid';
    case TRANSFERRED = 'transferred';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * الحالات اللي القسط فيها لسه عليه فلوس مطلوبة.
     */
    public static function openValues(): array
    {
        return [self::PENDING->value, self::OVERDUE->value, self::PartiallyPaid->value];
    }

    public function label(): string
    {
        return __('enums.installment-statuses.' . $this->value);
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::PAID => 'success',
            self::OVERDUE => 'danger',
            self::PartiallyPaid => 'info',
            self::TRANSFERRED => 'purple',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::PENDING => 'clock',
            self::PAID => 'check',
            self::OVERDUE => 'alert-triangle',
            self::PartiallyPaid => 'progress',
            self::TRANSFERRED => 'arrows-exchange',
        };
    }

    public function badge(): string
    {
        return '<span class="badge bg-' . $this->color() . '-lt text-' . $this->color() . '">' .
            '<i class="ti ti-' . $this->icon() . ' me-1"></i>' .
            e($this->label()) .
            '</span>';
    }
}