<?php

namespace App\Models;

use App\Enums\TransferPricingMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * سجل نقل طالب من عضوية لعضوية. السجل ده immutable: مفيش تعديل ولا حذف.
 * لو النقل كان غلط، التصحيح بيبقى نقل جديد، مش تعديل في القديم.
 */
class GroupMemberTransfer extends Model
{
    protected $fillable = [
        'student_id',
        'from_group_member_id',
        'to_group_member_id',
        'from_group_id',
        'to_group_id',
        'pricing_mode',
        'original_price',
        'carried_credit_before',
        'paid_before_transfer',
        'remaining_transferred',
        'new_price',
        'price_delta',
        'new_total_cost',
        'refund_amount',
        'refund_transaction_id',
        'attended_lectures_from',
        'from_group_progress',
        'to_group_progress',
        'schedule_snapshot',
        'reason',
        'notes',
        'transferred_by',
        'transferred_at',
        'idempotency_key',
    ];

    protected $casts = [
        'pricing_mode' => TransferPricingMode::class,
        'original_price' => 'decimal:2',
        'carried_credit_before' => 'decimal:2',
        'paid_before_transfer' => 'decimal:2',
        'remaining_transferred' => 'decimal:2',
        'new_price' => 'decimal:2',
        'price_delta' => 'decimal:2',
        'new_total_cost' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'schedule_snapshot' => 'array',
        'transferred_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('سجل النقل لا يمكن تعديله.'));
        static::deleting(fn () => throw new LogicException('سجل النقل لا يمكن حذفه.'));
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function fromMember(): BelongsTo
    {
        return $this->belongsTo(GroupMember::class, 'from_group_member_id');
    }

    public function toMember(): BelongsTo
    {
        return $this->belongsTo(GroupMember::class, 'to_group_member_id');
    }

    public function fromGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'from_group_id')->withTrashed();
    }

    public function toGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'to_group_id')->withTrashed();
    }

    public function transferredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'transferred_by');
    }

    public function refundTransaction(): BelongsTo
    {
        return $this->belongsTo(StudentAccountTransaction::class, 'refund_transaction_id');
    }
}