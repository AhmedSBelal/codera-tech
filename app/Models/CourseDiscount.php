<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DiscountType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class CourseDiscount extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'course_id',
        'type',
        'value',
        'reason',
        'valid_from',
        'valid_to',
        'is_active',
        'created_by',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => DiscountType::class,
            'value' => 'decimal:2',
            'valid_from' => 'datetime',
            'valid_to' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Discounts that are currently within their valid_from/valid_to window
     * (or have no window restriction at all) AND are flagged active.
     * This is the scope the enrollment pricing service must use — never
     * `active()` alone — so an `is_active = true` row outside its date
     * range is correctly excluded.
     */
    public function scopeCurrentlyApplicable(Builder $query, ?Carbon $at = null): Builder
    {
        $at ??= now();

        return $query->active()
            ->where(function (Builder $q) use ($at) {
                $q->whereNull('valid_from')->orWhere('valid_from', '<=', $at);
            })
            ->where(function (Builder $q) use ($at) {
                $q->whereNull('valid_to')->orWhere('valid_to', '>=', $at);
            });
    }

    /**
     * Compute the discount amount this row contributes against a given price.
     */
    public function amountAgainst(string $price): string
    {
        if ($this->type === DiscountType::Percentage) {
            return bcdiv(bcmul($price, (string) $this->value, 4), '100', 2);
        }

        return (string) $this->value;
    }
}
