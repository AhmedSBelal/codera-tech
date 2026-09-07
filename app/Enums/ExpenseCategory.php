<?php

namespace App\Enums;

enum ExpenseCategory: string
{
    case RENT = 'rent';
    case SALARIES = 'salaries';
    case MARKETING = 'marketing';
    case UTILITIES = 'utilities'; // كهرباء، ماء، انترنت
    case MAINTENANCE = 'maintenance';
    case OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::RENT => 'إيجار',
            self::SALARIES => 'مرتبات',
            self::MARKETING => 'تسويق وإعلان',
            self::UTILITIES => 'مرافق وخدمات',
            self::MAINTENANCE => 'صيانة',
            self::OTHER => 'أخرى',
        };
    }

    public static function all(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
