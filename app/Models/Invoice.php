<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Invoice extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'group_member_id',
        'installment_id',
        'subtotal',
        'discount_amount',
        'total_amount',
        'paid_amount',
        'remaining_amount',
        'status',
        'due_date',
        'issued_at',
        'notes',
        'language',
        'is_notified',
        'notified_at',
        'issued_by',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'issued_at' => 'datetime',
        'due_date' => 'date',
        'is_notified' => 'boolean',
        'notified_at' => 'datetime',
    ];

    protected static function booted()
    {
        // ✅ Global Scope لمدير الفرع
        static::addGlobalScope('branch', function (Builder $builder) {
            if (auth()->check() && auth()->user()->hasRole('branch-manager')) {
                $builder->whereHas('groupMember.group', function ($q) {
                    $q->where('branch_id', auth()->user()->branch_id);
                });
            }
        });
    }

    public function groupMember(): BelongsTo
    {
        return $this->belongsTo(GroupMember::class);
    }

    public function installment(): BelongsTo
    {
        return $this->belongsTo(Installment::class);
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    // ✅ إنشاء رقم فاتورة تلقائي
    public static function generateInvoiceNumber(): string
    {
        $year = date('Y');
        $lastInvoice = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();
        
        $number = $lastInvoice ? (intval(substr($lastInvoice->invoice_number, -4)) + 1) : 1;
        
        return 'INV-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    // ✅ تحديث حالة الفاتورة
    public function updateStatus(): void
    {
        if ($this->paid_amount >= $this->total_amount) {
            $this->status = 'paid';
            $this->remaining_amount = 0;
        } elseif ($this->paid_amount > 0) {
            $this->status = 'partial';
            $this->remaining_amount = $this->total_amount - $this->paid_amount;
        } else {
            $this->status = 'pending';
            $this->remaining_amount = $this->total_amount;
        }

        // التحقق من التأخير
        if ($this->due_date && $this->due_date->isPast() && $this->status !== 'paid') {
            $this->status = 'overdue';
        }

        $this->save();
    }
}