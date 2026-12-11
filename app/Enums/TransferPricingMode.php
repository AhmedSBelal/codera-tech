<?php

namespace App\Enums;

enum TransferPricingMode: string
{
    /** الطالب بيكمل بنفس سعر الكورس اللي اتسجل بيه (الافتراضي) */
    case KeepPrice = 'keep_price';

    /** يتحسب سعر جديد من الجروب الجديد (صلاحية منفصلة) */
    case Reprice = 'reprice';

    public function label(): string
    {
        return __('dashboard.groups.members.transfer.' . $this->value);
    }
}