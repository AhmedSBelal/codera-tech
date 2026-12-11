<?php

namespace App\Enums;

enum TransactionType: string
{
    case OpeningBalance = 'opening_balance';
    case Deposit = 'deposit';
    case InstallmentPayment = 'installment_payment';
    case Refund = 'refund';
    case Adjustment = 'adjustment';
    case Reversal = 'reversal';
    case TransferRefund = 'transfer_refund';

    public function label(): string
    {
        return match ($this) {
            self::OpeningBalance => 'رصيد افتتاحي',
            self::Deposit => 'إيداع',
            self::InstallmentPayment => 'سداد قسط',
            self::Refund => 'استرداد',
            self::Adjustment => 'تسوية مالية',
            self::Reversal => 'عكس عملية',
            self::TransferRefund => 'استرداد فرق نقل',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::OpeningBalance => 'database',
            self::Deposit => 'cash',
            self::InstallmentPayment => 'receipt',
            self::Refund => 'arrow-back-up',
            self::Adjustment => 'settings',
            self::Reversal => 'arrow-back',
            self::TransferRefund => 'arrows-exchange',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::OpeningBalance => 'secondary',
            self::Deposit => 'success',
            self::InstallmentPayment => 'primary',
            self::Refund => 'warning',
            self::Adjustment => 'info',
            self::Reversal => 'danger',
            self::TransferRefund => 'purple',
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