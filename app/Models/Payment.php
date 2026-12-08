<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Models\StudentAccountTransaction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_member_id',
        'installment_id',
        'account_transaction_id',
        'amount',
        'payment_date',
        'payment_method',
        'transaction_id',
        'receipt_image',
        'notes',
        'received_by',
        'status',
        'reversed_by',
        'reversed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
        'payment_method' => PaymentMethod::class,
        'reversed_at' => 'datetime',
    ];

    // Relationships

    public function reversedBy()
    {
        return $this->belongsTo(User::class, 'reversed_by');
    }

    public function groupMember()
    {
        return $this->belongsTo(GroupMember::class);
    }

    public function installment()
    {
        return $this->belongsTo(Installment::class);
    }

    public function receivedByUser()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

        public function accountTransaction(): BelongsTo
    {
        return $this->belongsTo(StudentAccountTransaction::class, 'account_transaction_id');
    }

}
