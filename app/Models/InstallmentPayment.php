<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstallmentPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_transaction_id',
        'installment_id',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    // ==================== Relationships ====================

    public function accountTransaction()
    {
        return $this->belongsTo(StudentAccountTransaction::class, 'account_transaction_id');
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(StudentAccountTransaction::class, 'account_transaction_id');
    }

    public function installment(): BelongsTo
    {
        return $this->belongsTo(Installment::class);
    }

    // ==================== Scopes ====================

    public function scopeForInstallment($query, int $installmentId)
    {
        return $query->where('installment_id', $installmentId);
    }

    public function scopeForTransaction($query, int $transactionId)
    {
        return $query->where('account_transaction_id', $transactionId);
    }
}