<?php

namespace App\Enums;

enum LeadStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case FollowUp = 'follow_up';
    case Qualified = 'qualified';
    case Enrolled = 'enrolled';
    case NotInterested = 'not_interested';
    case Lost = 'lost';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get readable labels for dropdowns.
     */
    public static function labels(): array
    {
        return [
            self::New ->value => 'New',
            self::Contacted->value => 'Contacted',
            self::FollowUp->value => 'Follow Up',
            self::Qualified->value => 'Qualified',
            self::Enrolled->value => 'Enrolled',
            self::NotInterested->value => 'Not Interested',
            self::Lost->value => 'Lost',
        ];
    }
}
