<?php

namespace App\Models;

use App\Enums\InstallmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * المعادلة الثابتة للقسط:
 *   remaining_amount = due_amount − paid_amount − transferred_amount
 */
class Installment extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_member_id',
        'installment_number',
        'due_amount',
        'paid_amount',
        'remaining_amount',
        'transferred_amount',
        'transferred_from_installment_id',
        'due_on_lecture_number',
        'status',
        'paid_at',
        'due_date',
    ];

    protected $casts = [
        'due_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'transferred_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'status' => InstallmentStatus::class,
        'due_date' => 'date',
    ];

    protected static function booted()
    {
        static::creating(function ($installment) {
            if (is_null($installment->remaining_amount)) {
                $installment->remaining_amount = max(
                    0,
                    (float) $installment->due_amount
                        - (float) ($installment->paid_amount ?? 0)
                        - (float) ($installment->transferred_amount ?? 0)
                );
            }
        });
    }

    // ==================== Relationships ====================

    public function groupMember()
    {
        return $this->belongsTo(GroupMember::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'installment_id');
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    /** القسط القديم اللي القسط ده اتولد منه بعد نقل */
    public function transferredFrom(): BelongsTo
    {
        return $this->belongsTo(self::class, 'transferred_from_installment_id');
    }

    /** القسط الجديد اللي اتولد من القسط ده بعد نقل */
    public function transferredTo(): HasOne
    {
        return $this->hasOne(self::class, 'transferred_from_installment_id');
    }

    // ==================== State helpers ====================

    public function isPaid(): bool
    {
        return $this->status === InstallmentStatus::PAID;
    }

    public function isTransferred(): bool
    {
        return $this->status === InstallmentStatus::TRANSFERRED;
    }

    /** عليه فلوس مطلوبة لسه؟ */
    public function isOpen(): bool
    {
        return in_array($this->status?->value, InstallmentStatus::openValues(), true)
            && (float) $this->remaining_amount > 0;
    }

    public function getGroupAttribute()
    {
        return $this->groupMember?->group;
    }

    public function getPaymentPercentageAttribute(): float
    {
        if ((float) $this->due_amount <= 0) {
            return 0;
        }

        return round(((float) $this->paid_amount / (float) $this->due_amount) * 100, 1);
    }

    // ==================== Legacy ====================

    /**
     * @deprecated استخدم PaymentService::payInstallmentFromWallet() — الدالة دي
     * ما بتسجلش Payment ولا حركة محفظة، وبتكسر التطابق مع الـ ledger.
     */
    public function registerPayment(float $amount): void
    {
        if ($this->isTransferred()) {
            throw new \DomainException(__('dashboard.groups.members.transfer.errors.installment_transferred'));
        }

        $this->paid_amount = (float) $this->paid_amount + $amount;
        $this->updatePaymentStatus();
    }

    /**
     * @deprecated استخدم PaymentService::recalculateInstallment().
     */
    public function updatePaymentStatus(): void
    {
        $due = (float) $this->due_amount;
        $paid = (float) $this->paid_amount;
        $transferred = (float) $this->transferred_amount;
        $remaining = max(0, round($due - $paid - $transferred, 2));

        $this->remaining_amount = $remaining;

        if ($transferred > 0 && $remaining <= 0) {
            $this->status = InstallmentStatus::TRANSFERRED->value;
        } elseif ($remaining <= 0) {
            $this->status = InstallmentStatus::PAID->value;
            $this->paid_at = $this->paid_at ?? now();
        } elseif ($paid > 0) {
            $this->status = InstallmentStatus::PartiallyPaid->value;
        } else {
            $this->status = InstallmentStatus::PENDING->value;
        }

        $this->save();
    }
}