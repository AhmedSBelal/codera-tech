<?php

namespace App\Enums;

enum PartnerType: string
{
    case Agency = 'agency';         // شركة تسويق أو وكالة
    case Influencer = 'influencer'; // مؤثر على وسائل التواصل
    case Company = 'company';       // شركة أو مؤسسة تجارية
    case Individual = 'individual'; // فرد مستقل أو فريلانسر
    case Organization = 'organization'; // مؤسسة غير ربحية أو جهة رسمية
    case Reseller = 'reseller';     // موزع أو وكيل بيع
    case Affiliate = 'affiliate';   // شريك تسويق بالعمولة
    case StudentActivist = 'student_activist'; // ناشط طلابي
    case Other = 'other';           // نوع آخر غير مصنف

    /**
     * Get all enum values as array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get readable labels (useful for dropdowns)
     */
    public static function labels(): array
    {
        return [
            self::Agency->value => 'Agency',
            self::Influencer->value => 'Influencer',
            self::Company->value => 'Company',
            self::Individual->value => 'Individual',
            self::Organization->value => 'Organization',
            self::Reseller->value => 'Reseller',
            self::Affiliate->value => 'Affiliate',
            self::Other->value => 'Other',
        ];
    }
}
