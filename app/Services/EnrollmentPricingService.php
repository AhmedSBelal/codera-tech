<?php

// app/Services/EnrollmentPricingService.php
namespace App\Services;

use App\Enums\EnrollmentType;
use App\Models\Group;

class EnrollmentPricingService
{
    public function calculate(
        Group $group,
        EnrollmentType $type,
        float $manualDiscount = 0,
        ?float $privatePrice = null,
    ): array {
        $autoDiscounts = [];
        $autoTotal = 0.0;

        if ($type === EnrollmentType::Private) {
            $basePrice = max(0, (float) $privatePrice);
            // لا خصومات تلقائية على الخصوصي
        } else {
            $groupMode = $group->delivery_mode instanceof \BackedEnum
                ? $group->delivery_mode->value
                : $group->delivery_mode;

            $deliveryMode = $group->course->deliveryModes
                ->filter(function ($m) use ($groupMode) {
                    $mode = $m->mode instanceof \BackedEnum ? $m->mode->value : $m->mode;
                    return $mode === $groupMode && $m->is_active;
                })
                ->first();

            $basePrice = (float) ($deliveryMode->price ?? 0);

            foreach ([
                'course' => $group->course->discounts,
                'group' => $group->discounts,
            ] as $source => $discounts) {
                foreach ($discounts->filter(fn($d) => $this->isActive($d)) as $d) {
                    $amount = $d->type->value === 'percentage'
                        ? round($basePrice * $d->value / 100, 2)
                        : (float) $d->value;

                    $autoDiscounts[] = [
                        'source' => $source,
                        'reason' => $d->reason ?? __('dashboard.groups.members.create.' . $source . '_discount'),
                        'type' => $d->type->value,
                        'value' => (float) $d->value,
                        'amount' => $amount,
                    ];
                    $autoTotal += $amount;
                }
            }
            $autoTotal = min($autoTotal, $basePrice);
        }

        $manual = min(max(0, $manualDiscount), $basePrice - $autoTotal);

        return [
            'base_price' => round($basePrice, 2),
            'auto_discounts' => $autoDiscounts,
            'auto_total' => round($autoTotal, 2),
            'manual_discount' => round($manual, 2),
            'total_discount' => round($autoTotal + $manual, 2),
            'total_cost' => round(max(0, $basePrice - $autoTotal - $manual), 2),
        ];
    }

    private function isActive($d): bool
    {
        return $d->is_active
            && (!$d->valid_from || !$d->valid_from->gt(now()))
            && (!$d->valid_to || !$d->valid_to->lt(now()));
    }
}