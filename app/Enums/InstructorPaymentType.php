<?php

namespace App\Enums;

enum InstructorPaymentType: string
{
    case FIXED = 'fixed';
    case PERCENTAGE = 'percentage';

    public function label(): string
    {
        return match ($this) {
            self::FIXED => 'مبلغ ثابت',
            self::PERCENTAGE => 'نسبة مئوية',
        };
    }

    public static function all(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
