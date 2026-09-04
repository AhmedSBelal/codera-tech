<?php

namespace App\Enums;

enum PartnerType: string
{
    case Agency = 'agency';        
    case Influencer = 'influencer';
    case Company = 'company';      
    case Individual = 'individual';
    case Organization = 'organization'; 
    case Reseller = 'reseller';    
    case Affiliate = 'affiliate';   
    case StudentActivist = 'student_activist'; 
    case Other = 'other';           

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
