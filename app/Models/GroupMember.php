<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use App\Enums\EnrollmentType;
use App\Enums\GroupMemberStatus;
use App\Enums\InstallmentStatus;
use App\Enums\PaymentMethodType;
use App\Models\GroupMemberTransfer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GroupMember extends Model
{
    use HasFactory;

    /**
     * ⚠️ active_student_key عمود generated؛ ممنوع يدخل fillable أو يتكتب.
     */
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
        'carried_credit',
        'transferred_out_amount',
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
        'carried_credit' => 'decimal:2',
        'transferred_out_amount' => 'decimal:2',
        'status' => GroupMemberStatus::class,
        'enrollment_type' => EnrollmentType::class,
        'base_price' => 'decimal:2',
    ];

    // ==================== Relationships ====================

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

    public function attendances()
    {
        return $this->hasMany(LectureAttendance::class);
    }

    /** النقل اللي خرج من العضوية دي (لو اتنقلت) */
    public function transferOut(): HasOne
    {
        return $this->hasOne(GroupMemberTransfer::class, 'from_group_member_id');
    }

    /** النقل اللي جاب العضوية دي (لو هي نتيجة نقل) */
    public function transferIn(): HasOne
    {
        return $this->hasOne(GroupMemberTransfer::class, 'to_group_member_id');
    }

    // ==================== Financial accessors ====================

    /**
     * المدفوع فعليًا على العضوية دي (من غير الدفعات المعكوسة).
     */
    public function getPaidAmountAttribute(): float
    {
        $payments = $this->relationLoaded('payments')
            ? $this->payments
            : $this->payments()->get(['amount', 'status']);

        return round((float) $payments->where('status', '!=', 'reversed')->sum('amount'), 2);
    }

    /**
     * التكلفة اللي العضوية دي مسؤولة عنها فعلًا (بعد طرح الدين اللي اتنقل منها).
     */
    public function getEffectiveCostAttribute(): float
    {
        return max(0, round((float) $this->total_cost - (float) $this->transferred_out_amount, 2));
    }

    /**
     * سعر الكورس الأصلي للطالب (بما فيه اللي دفعه في عضويات سابقة).
     */
    public function getOriginalPriceAttribute(): float
    {
        return round((float) $this->total_cost + (float) $this->carried_credit, 2);
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, round($this->effective_cost - $this->paid_amount, 2));
    }

    public function getPaymentPercentageAttribute(): float
    {
        $cost = $this->effective_cost;

        if ($cost <= 0) {
            return 0;
        }

        return round(($this->paid_amount / $cost) * 100, 1);
    }

    public function getIsFullyPaidAttribute(): bool
    {
        return $this->remaining_amount <= 0;
    }

    public function getHasOverdueAttribute(): bool
    {
        return $this->installments()
            ->whereIn('status', InstallmentStatus::openValues())
            ->where('remaining_amount', '>', 0)
            ->whereDate('due_date', '<', today())
            ->exists();
    }

    // ==================== Other accessors ====================

    public function getIsPrivateAttribute(): bool
    {
        return $this->enrollment_type === EnrollmentType::Private;
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status->label();
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status->badge();
    }

    public function getStatusColorAttribute(): string
    {
        return $this->status->color();
    }

    public function getStatusIconAttribute(): string
    {
        return $this->status->icon();
    }

    public function getDurationInDaysAttribute()
    {
        if (! $this->left_at) {
            return null;
        }

        return $this->joined_at->diffInDays($this->left_at) + 1;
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

    // ==================== State helpers ====================

    public function isTransferable(): bool
    {
        return $this->status?->isTransferable() ?? false;
    }

    public function isTransferred(): bool
    {
        return $this->status === GroupMemberStatus::Transferred;
    }

    // ==================== Scopes ====================

    /**
     * Subquery للمدفوع الفعلي (من غير المعكوس) — مستخدمة في الفلاتر والإحصائيات.
     */
    public static function paidSubquery(): string
    {
        return "(SELECT COALESCE(SUM(p.amount), 0) FROM payments p
                 WHERE p.group_member_id = group_members.id AND p.status <> 'reversed')";
    }

    /**
     * فلتر حالة الدفع (paid | partial | unpaid) على التكلفة الفعلية.
     * مصدر واحد بدل الـ whereRaw المكرر في GroupController و GroupMemberController.
     */
    public function scopeWherePaymentStatus(Builder $query, ?string $status): Builder
    {
        $paid = self::paidSubquery();
        $cost = '(group_members.total_cost - group_members.transferred_out_amount)';

        return match ($status) {
            'paid' => $query->whereRaw("$cost <= $paid"),
            'partial' => $query->whereRaw("$cost > $paid")->whereRaw("$paid > 0"),
            'unpaid' => $query->whereRaw("$paid = 0"),
            default => $query,
        };
    }

    public function scopeOccupying(Builder $query): Builder
    {
        return $query->whereIn('status', GroupMemberStatus::occupyingValues());
    }

    public function scopePrivate(Builder $q): Builder
    {
        return $q->where('enrollment_type', EnrollmentType::Private);
    }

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

    public function scopeTransferred(Builder $query): Builder
    {
        return $query->where('status', GroupMemberStatus::Transferred);
    }

    public function scopeByStudent(Builder $query, $studentId): Builder
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeByGroup(Builder $query, $groupId): Builder
    {
        return $query->where('group_id', $groupId);
    }

    // ==================== Business logic ====================
    // كل الانتقالات دي بتبدأ من Active أو Suspended بس، فعضوية Transferred
    // مستحيل ترجع "تحيا" من هنا.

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

        return $this->update(['status' => GroupMemberStatus::Suspended]);
    }

    public function reactivate(): bool
    {
        if ($this->status !== GroupMemberStatus::Suspended) {
            return false;
        }

        return $this->update(['status' => GroupMemberStatus::Active]);
    }
}