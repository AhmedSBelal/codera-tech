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
    case Proposal = 'proposal';
    case Negotiation = 'negotiation';
    case Closed = 'closed';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get translated label based on current locale.
     */
    public function label(): string
    {
        return __('enums.lead_status.' . $this->value);
    }

    /**
     * Get all labels as array (for dropdowns).
     */
    public static function labels(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($status) => [$status->value => $status->label()])
            ->toArray();
    }
}
