<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseDeliveryMode extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'course_id',
        'mode',
        'price',
        'installments_count',
        'max_installments_count',
        'default_discount_type',
        'default_discount_value',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'installments_count' => 'integer',
        'max_installments_count' => 'integer',
        'default_discount_value' => 'decimal:2',
        'is_active' => 'boolean',
    ];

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

    // ✅ حساب السعر بعد الخصم الافتراضي
    public function getPriceAfterDiscountAttribute(): float
    {
        if (!$this->default_discount_type || !$this->default_discount_value) {
            return $this->price;
        }

        if ($this->default_discount_type === 'percentage') {
            return $this->price - ($this->price * $this->default_discount_value / 100);
        }

        return max(0, $this->price - $this->default_discount_value);
    }
}