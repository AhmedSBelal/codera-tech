<?php

namespace App\Enums;

enum PaymentGateway: string
{
    case CASH = 'cash';
    case CARD = 'card';
    case BANK_TRANSFER = 'bank_transfer';
    case ONLINE_PAYMENT = 'online_payment';

    public function label(): string
    {
        return match($this) {
            self::CASH => 'كاش',
            self::CARD => 'بطاقة ائتمان',
            self::BANK_TRANSFER => 'تحويل بنكي',
            self::ONLINE_PAYMENT => 'دفع إلكتروني',
        };
    }

    public static function all(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}