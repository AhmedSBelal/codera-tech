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
     * Get translated label based on current locale.
     */
    public function label(): string
    {
        return __('enums.lead_source.' . $this->value);
    }

    /**
     * Get all labels as array (for dropdowns).
     */
    public static function labels(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($source) => [$source->value => $source->label()])
            ->toArray();
    }
}