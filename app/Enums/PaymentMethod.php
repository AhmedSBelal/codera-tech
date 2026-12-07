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
    case StudentWallet = 'student_wallet';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Cash => 'نقداً',
            self::VodafoneCash => 'فودافون كاش',
            self::OrangeCash => 'أورانج كاش',
            self::EtisalatCash => 'اتصالات كاش',
            self::WePay => 'وي باي',
            self::BankTransfer => 'تحويل بنكي',
            self::InstaPay => 'إنستا باي',
            self::CreditCard => 'بطاقة ائتمان',
            self::Check => 'شيك',
            self::Other => 'أخرى',  // ✅ أضف ده
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Cash => 'cash',
            self::VodafoneCash => 'device-mobile',
            self::OrangeCash => 'device-mobile',
            self::EtisalatCash => 'device-mobile',
            self::WePay => 'device-mobile',
            self::BankTransfer => 'building-bank',
            self::InstaPay => 'credit-card',
            self::CreditCard => 'credit-card',
            self::Check => 'check',
            self::Other => 'help-circle',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Cash => 'success',
            self::VodafoneCash => 'danger',
            self::OrangeCash => 'warning',
            self::EtisalatCash => 'info',
            self::WePay => 'primary',
            self::BankTransfer => 'azure',
            self::InstaPay => 'purple',
            self::CreditCard => 'indigo',
            self::Check => 'teal',
            self::Other => 'secondary',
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
