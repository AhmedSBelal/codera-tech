<?php

namespace App\Enums;

enum TransactionDirection: string
{
    case Credit = 'credit';   // يزيد الرصيد (دائن)
    case Debit = 'debit';     // ينقص الرصيد (مدين)

    public function label(): string
    {
        return match ($this) {
            self::Credit => 'دائن (+)',
            self::Debit => 'مدين (-)',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Credit => 'arrow-up-right',
            self::Debit => 'arrow-down-right',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Credit => 'success',
            self::Debit => 'danger',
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