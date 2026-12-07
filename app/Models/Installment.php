<?php

namespace App\Models;

use App\Enums\InstallmentStatus;
use App\Models\InstallmentPayment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Installment extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_member_id',
        'installment_number',
        'due_amount',
        'paid_amount',
        'remaining_amount',
        'due_on_lecture_number',
        'status',
        'paid_at',
        'due_date',
    ];

    protected $casts = [
        'due_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'status' => InstallmentStatus::class,
        'due_date' => 'date',
    ];

    // relationships

    public function installmentPayments(): HasMany
    {
        return $this->hasMany(InstallmentPayment::class, 'installment_id');
    }
    public function groupMember()
    {
        return $this->belongsTo(GroupMember::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'installment_id');
    }

    public function isPaid(): bool
    {
        return $this->status === InstallmentStatus::PAID;
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    // public function getDueDateAttribute()
    // {
    //     if (!$this->due_on_lecture_number) {
    //         return null;
    //     }

    //     $group = $this->groupMember?->group;  // ✅ Null-safe

    //     if (!$group) {
    //         return null;
    //     }

    //     $lecture = $group->lectures()
    //         ->where('lecture_number', $this->due_on_lecture_number)
    //         ->first();

    //     return $lecture?->date;  // ✅ Null-safe
    // }

    /**
     * نسبة السداد (تستخدم في الـ View modal / progress bar).
     */
    public function getPaymentPercentageAttribute(): float
    {
        if ((float) $this->due_amount <= 0) {
            return 0;
        }

        return round(((float) $this->paid_amount / (float) $this->due_amount) * 100, 1);
    }

    public function registerPayment(float $amount): void
    {
        $this->paid_amount = (float) $this->paid_amount + $amount;
        $this->updatePaymentStatus();
    }

    protected static function booted()
    {
        static::creating(function ($installment) {
            if (is_null($installment->remaining_amount)) {
                $installment->remaining_amount = $installment->due_amount;
            }
        });
    }

    /**
     * تحديث حالة القسط بناءً على المبلغ المدفوع.
     * تم توحيد القيم مع InstallmentStatus Enum (partially_paid بدل partial).
     */
    public function updatePaymentStatus(): void
    {
        if ($this->paid_amount >= $this->due_amount) {
            $this->status = InstallmentStatus::PAID->value;
            $this->paid_at = $this->paid_at ?? now();
            $this->remaining_amount = 0;
        } elseif ($this->paid_amount > 0) {
            $this->status = InstallmentStatus::PartiallyPaid->value;
            $this->remaining_amount = $this->due_amount - $this->paid_amount;
        } else {
            $this->status = InstallmentStatus::PENDING->value;
            $this->remaining_amount = $this->due_amount;
        }

        $this->save();
    }

        /**
     * الحصول على الجروب المرتبط بالقسط (عن طريق الـ GroupMember)
     * بيسمح باستخدام $installment->group
     */
    public function getGroupAttribute()
    {
        return $this->groupMember?->group;
    }

}
