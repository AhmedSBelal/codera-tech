<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class StudentAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'balance',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    // ==================== Relationships ====================

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(StudentAccountTransaction::class);
    }

    // ==================== Scopes ====================

    public function scopeWithPositiveBalance($query)
    {
        return $query->where('balance', '>', 0);
    }

    public function scopeWithNegativeBalance($query)
    {
        return $query->where('balance', '<', 0);
    }

    // ==================== Business Logic ====================

    /**
     * حساب الرصيد من الحركات (للتحقق من صحة الرصيد المخزن)
     */
    public function calculateBalance(): float
    {
        $credits = $this->transactions()
            ->where('direction', 'credit')
            ->where('status', 'posted')
            ->sum('amount');

        $debits = $this->transactions()
            ->where('direction', 'debit')
            ->where('status', 'posted')
            ->sum('amount');

        return round($credits - $debits, 2);
    }

    /**
     * التحقق من تطابق الرصيد المخزن مع المحسوب
     */
    public function isBalanceCorrect(): bool
    {
        return abs($this->balance - $this->calculateBalance()) < 0.01;
    }

    /**
     * تصحيح الرصيد المخزن (يُستخدم في الـ reconciliation)
     */
    public function reconcileBalance(): float
    {
        $correctBalance = $this->calculateBalance();
        $this->update(['balance' => $correctBalance]);
        return $correctBalance;
    }

    /**
     * إضافة رصيد (Credit) — مع lock
     */
    public function credit(float $amount, array $transactionData = []): StudentAccountTransaction
    {
        return DB::transaction(function () use ($amount, $transactionData) {
            $account = static::whereKey($this->getKey())->lockForUpdate()->firstOrFail();

            $transaction = $account->transactions()->create(array_merge($transactionData, [
                'direction' => 'credit',
                'amount' => $amount,
                'status' => 'posted',
                'posted_at' => now(),
            ]));

            $this->increment('balance', $amount);

            return $transaction;
        });
    }

    /**
     * خصم رصيد (Debit) — مع lock + التحقق من الرصيد
     */
    public function debit(float $amount, array $transactionData = []): StudentAccountTransaction
    {
        return DB::transaction(function () use ($amount, $transactionData) {
            $account = static::whereKey($this->getKey())->lockForUpdate()->firstOrFail();

            if ($account->balance < $amount) {
                throw new \RuntimeException('رصيد الحساب غير كافٍ');
            }

            $transaction = $account->transactions()->create(array_merge($transactionData, [
                'direction' => 'debit',
                'amount' => $amount,
                'status' => 'posted',
                'posted_at' => now(),
            ]));

            $this->decrement('balance', $amount);

            return $transaction;
        });
    }

    /**
     * عكس حركة سابقة
     */
    public function reverseTransaction(StudentAccountTransaction $transaction): StudentAccountTransaction
    {
        if ($transaction->status === 'reversed') {
            throw new \RuntimeException('الحركة معكوسة بالفعل');
        }

        return DB::transaction(function () use ($transaction) {
            if ($transaction->status->value === 'reversed') {
                throw new \RuntimeException('الحركة معكوسة بالفعل');
            }

            return DB::transaction(function () use ($transaction) {
                $account = static::whereKey($this->getKey())->lockForUpdate()->firstOrFail();
                $isCredit = $transaction->direction->value === 'credit';

                if ($isCredit && $account->balance < $transaction->amount) {
                    throw new \RuntimeException('لا يمكن إلغاء الحركة لأن الرصيد الحالي أقل من المبلغ.');
                }

                $reversal = $account->transactions()->create([
                    'type' => 'reversal',
                    'direction' => $isCredit ? 'debit' : 'credit',
                    'amount' => $transaction->amount,
                    'status' => 'posted',
                    'notes' => 'عكس للحركة #' . $transaction->id,
                    'reversal_of_id' => $transaction->id,
                    'posted_at' => now(),
                    'created_by' => auth()->id(),
                ]);

                $transaction->update(['status' => 'reversed']);
                $isCredit ? $account->decrement('balance', $transaction->amount)
                    : $account->increment('balance', $transaction->amount);

                return $reversal;
            });
        });
    }
}