<?php

namespace App\Enums;

enum PaymentMethodType: string
{
    case FULL = 'full';
    case INSTALLMENTS = 'installments';

    public function label(): string
    {
        return match ($this) {
            self::FULL => 'Full',
            self::INSTALLMENTS => 'Installments',
        };
    }

    public static function all(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
