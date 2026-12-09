<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use App\Enums\EnrollmentType;
use App\Enums\GroupMemberStatus;
use App\Enums\PaymentMethodType;
use Illuminate\Database\Eloquent\Builder;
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
        'enrollment_type',
        'base_price',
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
        'payment_method' => PaymentMethodType::class,
        'last_payment_at' => 'datetime',
        'total_paid' => 'decimal:2',
        'status' => GroupMemberStatus::class,
        'enrollment_type' => EnrollmentType::class,
        'base_price' => 'decimal:2'
    ];

    // ✅ مسحت الـ Constants القديمة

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

    public function attendances()
    {
        return $this->hasMany(LectureAttendance::class);
    }

    // ✅ Accessors محسّنة باستخدام الـ Enum

    public function getIsPrivateAttribute(): bool
    {
        return $this->enrollment_type === EnrollmentType::Private;
    }

    public function scopePrivate(Builder $q): Builder
    {
        return $q->where('enrollment_type', EnrollmentType::Private);
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status->label();
    }

    // ✅ لو محتاج الـ badge HTML مباشرة
    public function getStatusBadgeAttribute(): string
    {
        return $this->status->badge();
    }

    // ✅ لو محتاج اللون
    public function getStatusColorAttribute(): string
    {
        return $this->status->color();
    }

    // ✅ لو محتاج الأيقونة
    public function getStatusIconAttribute(): string
    {
        return $this->status->icon();
    }

    public function getDurationInDaysAttribute()
    {
        if (!$this->left_at) {
            return null;
        }

        return $this->joined_at->diffInDays($this->left_at) + 1;
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, $this->total_cost - $this->paid_amount);
    }

    public function getPaymentPercentageAttribute(): float
    {
        if ($this->total_cost <= 0) {
            return 0;
        }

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

    public function getAttendanceRateAttribute(): float
    {
        $total = $this->attendances()->count();
        if ($total === 0) {
            return 0;
        }

        $present = $this->attendances()
            ->whereIn('status', [AttendanceStatus::Present, AttendanceStatus::Late])
            ->count();

        return round(($present / $total) * 100, 1);
    }

    // ✅ Scopes محسّنة باستخدام الـ Enum
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', GroupMemberStatus::Active);
    }

    public function scopeLeft(Builder $query): Builder
    {
        return $query->where('status', GroupMemberStatus::Left);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', GroupMemberStatus::Completed);
    }

    public function scopeSuspended(Builder $query): Builder
    {
        return $query->where('status', GroupMemberStatus::Suspended);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', GroupMemberStatus::Pending);
    }

    public function scopeByStudent(Builder $query, $studentId): Builder
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeByGroup(Builder $query, $groupId): Builder
    {
        return $query->where('group_id', $groupId);
    }

    // ✅ Business logic methods محسّنة باستخدام الـ Enum
    public function leave(): bool
    {
        if ($this->status !== GroupMemberStatus::Active) {
            return false;
        }

        return $this->update([
            'status' => GroupMemberStatus::Left,
            'left_at' => now(),
        ]);
    }

    public function complete(): bool
    {
        if ($this->status !== GroupMemberStatus::Active) {
            return false;
        }

        return $this->update([
            'status' => GroupMemberStatus::Completed,
            'left_at' => now(),
        ]);
    }

    public function suspend(): bool
    {
        if ($this->status !== GroupMemberStatus::Active) {
            return false;
        }

        return $this->update([
            'status' => GroupMemberStatus::Suspended,
        ]);
    }

    public function reactivate(): bool
    {
        if ($this->status !== GroupMemberStatus::Suspended) {
            return false;
        }

        return $this->update([
            'status' => GroupMemberStatus::Active,
        ]);
    }
}
