<?php

namespace App\Models;

use App\Enums\TransactionDirection;
use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentAccountTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_account_id',
        'type',
        'direction',
        'amount',
        'status',
        'payment_method',
        'reference_number',
        'notes',
        'created_by',
        'posted_at',
        'reversal_of_id',
        'idempotency_key',
        'receipt_image',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'type' => TransactionType::class,
        'direction' => TransactionDirection::class,
        'status' => TransactionStatus::class,
        'posted_at' => 'datetime',
    ];

    // ==================== Relationships ====================

    public function getAllocationsAttribute()
    {
        return $this->payments->map(function ($p) {
            $inst = $p->installment;
            $group = $inst?->groupMember?->group;

            return [
                'installment_number' => $inst?->installment_number,
                'group' => $group?->name ?? $group?->code,
                'amount' => $p->amount,
            ];
        })->filter(fn($a) => $a['installment_number'] || $a['group'])->values();
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(StudentAccount::class, 'student_account_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'id');
        //                                                ↑ FK        ↑ Owner Key
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reversalOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reversal_of_id');
    }

    public function reversedBy(): HasMany
    {
        return $this->hasMany(self::class, 'reversal_of_id');
    }

    // ✅ العلاقة الجديدة: الحركة الواحدة قد يكون لها دفعة (أو دفعات في حالات نادرة)
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'account_transaction_id');
    }

    // ==================== Scopes ====================

    public function scopePosted($query)
    {
        return $query->where('status', 'posted');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReversed($query)
    {
        return $query->where('status', 'reversed');
    }

    public function scopeCredits($query)
    {
        return $query->where('direction', 'credit');
    }

    public function scopeDebits($query)
    {
        return $query->where('direction', 'debit');
    }

    public function scopeOfType($query, TransactionType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForStudent($query, int $studentId)
    {
        return $query->whereHas('account', fn($q) => $q->where('student_id', $studentId));
    }

    public function scopeNotReversed($query)
    {
        return $query->where('status', '!=', 'reversed');
    }

    // ==================== Business Logic ====================

    /**
     * هل الحركة معكوسة؟
     */
    public function isReversed(): bool
    {
        return $this->status === TransactionStatus::REVERSED;
    }

    /**
     * هل الحركة مرتبطة بقسط؟
     */
    public function isInstallmentPayment(): bool
    {
        return $this->type === TransactionType::INSTALLMENT_PAYMENT;
    }

    /**
     * توليد مفتاح idempotency تلقائياً لو مش موجود
     */
    protected static function booted()
    {
        static::creating(function ($transaction) {
            if (empty($transaction->idempotency_key)) {
                $transaction->idempotency_key = md5(
                    $transaction->student_account_id .
                    $transaction->type->value .
                    $transaction->amount .
                    now()->toDateTimeString() .
                    rand(1000, 9999)
                );
            }
        });
    }
}