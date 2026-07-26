<?php

namespace App\Enums;

enum InstallmentStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case OVERDUE = 'overdue';
    case PartiallyPaid = 'partially_paid';

    /**
     * جميع القيم كـ array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * الترجمة لكل حالة
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => __('enums.installment-statuses.pending'),
            self::PAID => __('enums.installment-statuses.paid'),
            self::OVERDUE => __('enums.installment-statuses.overdue'),
            self::PartiallyPaid => __('enums.installment-statuses.partially_paid'),
        };
    }

    /**
     * اللون لكل حالة
     */
    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::PAID => 'success',
            self::OVERDUE => 'danger',
            self::PartiallyPaid => 'info',
        };
    }

    /**
     * الأيقونة لكل حالة
     */
    public function icon(): string
    {
        return match ($this) {
            self::PENDING => 'clock',
            self::PAID => 'check',
            self::OVERDUE => 'alert-triangle',
            self::PartiallyPaid => 'progress',
        };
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