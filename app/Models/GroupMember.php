<?php

namespace App\Models;

use App\Enums\PaymentMethodType;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GroupMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'student_id',
        'joined_at',
        'left_at',
        'status',
        'discount_amount',
        'total_cost',
        'total_paid',
        'last_payment_at',
        'payment_method',
        'notes',
    ];

    protected $casts = [
        'joined_at' => 'datetime',
        'left_at' => 'datetime',
        'total_cost' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'payment_method' => PaymentMethodType::class, // وهنا
        'last_payment_at' => 'datetime',
        'total_paid' => 'decimal:2',
    ];

    // Constants for status
    const STATUS_ACTIVE = 'active';
    const STATUS_LEFT = 'left';
    const STATUS_COMPLETED = 'completed';
    const STATUS_SUSPENDED = 'suspended';

    const STATUS_PENDING = 'pending';

    // Relationships
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function installments()
    {
        return $this->hasMany(Installment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

        public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function getPaidAmountAttribute()
    {
        return $this->payments->sum('amount');
    }

 
    // Accessors
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => __('group_members.statuses.active'),
            self::STATUS_LEFT => __('group_members.statuses.left'),
            self::STATUS_COMPLETED => __('group_members.statuses.completed'),
            self::STATUS_SUSPENDED => __('group_members.statuses.suspended'),
            default => $this->status,
        };
    }

    public function getDurationInDaysAttribute()
    {
        if (!$this->left_at)
            return null;
        return $this->joined_at->diffInDays($this->left_at) + 1;
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, $this->total_cost - $this->paid_amount);
    }

    public function getPaymentPercentageAttribute(): float
    {
        if ($this->total_cost <= 0) return 0;
        return round(($this->paid_amount / $this->total_cost) * 100, 1);
    }

    public function getIsFullyPaidAttribute(): bool
    {
        return $this->remaining_amount <= 0;
    }

    public function getHasOverdueAttribute(): bool
    {
        return $this->installments()
            ->where('status', '!=', 'paid')
            ->where('due_date', '<', now())
            ->exists();
    }

    // Scopes
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeLeft(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_LEFT);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeByStudent(Builder $query, $studentId): Builder
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeByGroup(Builder $query, $groupId): Builder
    {
        return $query->where('group_id', $groupId);
    }

    // Business logic methods
    public function leave(): bool
    {
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        return $this->update([
            'status' => self::STATUS_LEFT,
            'left_at' => now(),
        ]);
    }

    public function complete(): bool
    {
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        return $this->update([
            'status' => self::STATUS_COMPLETED,
            'left_at' => now(),
        ]);
    }

    public function suspend(): bool
    {
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        return $this->update([
            'status' => self::STATUS_SUSPENDED,
        ]);
    }

    public function reactivate(): bool
    {
        if ($this->status !== self::STATUS_SUSPENDED) {
            return false;
        }

        return $this->update([
            'status' => self::STATUS_ACTIVE,
        ]);
    }
}