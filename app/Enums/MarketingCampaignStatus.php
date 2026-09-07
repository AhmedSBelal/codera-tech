<?php

namespace App\Enums;

enum MarketingCampaignStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => __('enums.marketing-campaign-statuses.draft'),
            self::Active => __('enums.marketing-campaign-statuses.active'),
            self::Completed => __('enums.marketing-campaign-statuses.completed'),
            self::Cancelled => __('enums.marketing-campaign-statuses.cancelled'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'secondary',
            self::Active => 'primary',
            self::Completed => 'success',
            self::Cancelled => 'danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Draft => 'file-text',
            self::Active => 'play-circle',
            self::Completed => 'check-circle',
            self::Cancelled => 'x-circle',
        };
    }
}
