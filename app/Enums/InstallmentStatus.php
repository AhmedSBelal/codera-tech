<?php

namespace App\Enums;

enum InstallmentStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case OVERDUE = 'overdue';
    case PartiallyPaid = 'partially_paid';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'معلق',
            self::PAID => 'مدفوع',
            self::OVERDUE => 'متأخر',
        };
    }

    public function badgeColor(): string
    {
        return match($this) {
            self::PENDING => 'bg-yellow',
            self::PAID => 'bg-green',
            self::OVERDUE => 'bg-red',
        };
    }

    public static function all(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}