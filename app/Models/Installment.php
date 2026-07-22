<?php

namespace App\Models;

use App\Enums\InstallmentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Installment extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_member_id',
        'installment_number',
        'due_amount',
        'due_on_lecture_number',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'due_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'status' => InstallmentStatus::class, // هنا السحر
    ];

    public function groupMember()
    {
        return $this->belongsTo(GroupMember::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function isPaid(): bool
    {
        return $this->status === InstallmentStatus::PAID;
    }

    /**
     * Get the reminders for the installment.
     */
    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    public function getDueDateAttribute()
    {
        if (!$this->due_on_lecture_number) {
            return null;
        }

        // Get the group this installment belongs to
        $group = $this->groupMember->group;

        // Get the lecture that corresponds to the due_on_lecture_number
        $lecture = $group->lectures()
            ->where('lecture_number', $this->due_on_lecture_number)
            ->first();

        // Return the lecture date if found
        return $lecture ? $lecture->date : null;
    }


    // في boot() method
    protected static function booted()
    {
        static::creating(function ($installment) {
            $installment->remaining_amount = $installment->due_amount;
        });
    }

    // تحديث حالة القسط
    public function updatePaymentStatus(): void
    {
        if ($this->paid_amount >= $this->due_amount) {
            $this->status = 'paid';
            $this->paid_at = now();
            $this->remaining_amount = 0;
        } elseif ($this->paid_amount > 0) {
            $this->status = 'partial';
            $this->remaining_amount = $this->due_amount - $this->paid_amount;
        } else {
            $this->status = 'pending';
            $this->remaining_amount = $this->due_amount;
        }
        
        $this->save();
    }

}