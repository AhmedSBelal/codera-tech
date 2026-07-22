<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cash = 'cash';
    case VodafoneCash = 'vodafone_cash';
    case OrangeCash = 'orange_cash';
    case EtisalatCash = 'etisalat_cash';
    case WePay = 'we_pay';
    case BankTransfer = 'bank_transfer';
    case InstaPay = 'instapay';
    case CreditCard = 'credit_card';
    case Check = 'check';

    case Other = 'other';

    public function label(): string
    {
        return match($this) {
            self::Cash => 'نقداً',
            self::VodafoneCash => 'فودافون كاش',
            self::OrangeCash => 'أورانج كاش',
            self::EtisalatCash => 'اتصالات كاش',
            self::WePay => 'وي باي',
            self::BankTransfer => 'تحويل بنكي',
            self::InstaPay => 'إنستا باي',
            self::CreditCard => 'بطاقة ائتمان',
            self::Check => 'شيك',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::Cash => 'ti-wallet',
            self::VodafoneCash => 'ti-device-mobile',
            self::BankTransfer => 'ti-building-bank',
            self::InstaPay => 'ti-credit-card',
            default => 'ti-credit-card',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Cash => 'bg-green-lt',
            self::VodafoneCash => 'bg-red-lt',
            self::BankTransfer => 'bg-blue-lt',
            self::InstaPay => 'bg-purple-lt',
            default => 'bg-secondary-lt',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function labels(): array
    {
        $labels = [];
        foreach (self::cases() as $case) {
            $labels[$case->value] = $case->label();
        }
        return $labels;
    }
}