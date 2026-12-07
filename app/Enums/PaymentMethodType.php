<?php

namespace App\Enums;

enum PaymentMethodType: string
{
    case FULL = 'full';
    case INSTALLMENTS = 'installments';
    case StudentWallet = 'student_wallet';

    public function label(): string
    {
        return match ($this) {
            self::FULL => 'Full',
            self::INSTALLMENTS => 'Installments',
            self::StudentWallet => 'محفظة الطالب',
        };
    }

    public static function all(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
