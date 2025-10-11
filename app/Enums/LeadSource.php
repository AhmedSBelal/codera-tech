<?php

namespace App\Enums;

enum LeadSource: string
{
    case Website = 'website';
    case Branch = 'branch';
    case Facebook = 'facebook';
    case Instagram = 'instagram';
    case Tiktok = 'tiktok';
    case X = 'X';
    case LinkedIn = 'linkedin';
    case Referral = 'referral';
    case Advertisement = 'advertisement';
    case Email = 'email';
    case Phone = 'phone';
    case WalkIn = 'walk_in';
    case Event = 'event';
    case OrganicSearch = 'organic_search';
    case Partner = 'partner';
    case Other = 'other';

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
            self::Website->value => 'Website',
            self::Branch->value => 'Branch',
            self::Facebook->value => 'Facebook',
            self::Instagram->value => 'Instagram',
            self::Tiktok->value => 'TikTok',
            self::X->value => 'X',
            self::LinkedIn->value => 'LinkedIn',
            self::Referral->value => 'Referral',
            self::Advertisement->value => 'Advertisement',
            self::Email->value => 'Email',
            self::Phone->value => 'Phone',
            self::WalkIn->value => 'Walk-in',
            self::Event->value => 'Event',
            self::OrganicSearch->value => 'Organic Search',
            self::Partner->value => 'Partner',
            self::Other->value => 'Other',
        ];
    }
}