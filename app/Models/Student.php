<?php

namespace App\Models;

use App\Enums\LeadSource;
use App\Models\StudentAccount;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'is_active',
        'lead_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships

     // ... الكود الموجود ...

    // ==================== Financial Relationships ====================

    /**
     * الحساب المالي للطالب
     */
    public function account(): HasOne
    {
        return $this->hasOne(StudentAccount::class);
    }

    /**
     * كل الحركات المالية للطالب
     */
    public function transactions(): HasManyThrough
    {
        return $this->hasManyThrough(
            StudentAccountTransaction::class,
            StudentAccount::class,
            'student_id',           // Foreign key on student_accounts
            'student_account_id',   // Foreign key on transactions
            'id',                   // Local key on students
            'id'                    // Local key on student_accounts
        );
    }

    // ==================== Scopes ====================

    /**
     * طلاب عندهم رصيد موجب
     */
    public function scopeWithPositiveBalance($query)
    {
        return $query->whereHas('account', fn($q) => $q->where('balance', '>', 0));
    }

    /**
     * طلاب عندهم رصيد سالب
     */
    public function scopeWithNegativeBalance($query)
    {
        return $query->whereHas('account', fn($q) => $q->where('balance', '<', 0));
    }

    /**
     * طلاب بدون حساب مالي
     */
    public function scopeWithoutAccount($query)
    {
        return $query->doesntHave('account');
    }

    /**
     * طلاب برصيد معين (أكبر من / أقل من)
     */
    public function scopeWithBalanceGreaterThan($query, float $amount)
    {
        return $query->whereHas('account', fn($q) => $q->where('balance', '>', $amount));
    }

    public function scopeWithBalanceLessThan($query, float $amount)
    {
        return $query->whereHas('account', fn($q) => $q->where('balance', '<', $amount));
    }

    public function profile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function branches()
    {
        return $this->belongsToMany(Branch::class, 'branch_student')
            ->withTimestamps();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class, 'lead_id');
    }

    public function groupMembers(): HasMany
    {
        return $this->hasMany(GroupMember::class);
    }

    public function activeGroups()
    {
        return $this->belongsToMany(Group::class, 'group_members')
            ->wherePivot('status', 'active')
            ->withPivot(['status', 'joined_at', 'left_at', 'total_cost', 'discount_amount', 'payment_method']);
    }

    public function allGroups()
    {
        return $this->belongsToMany(Group::class, 'group_members')
             ->withPivot('id', 'status', 'total_cost', 'total_paid', 'discount_amount', 'joined_at', 'left_at') 
                ->withTimestamps();
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(MarketingCampaign::class, 'campaign_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasManyThrough(
            Invoice::class,
            GroupMember::class,
            'student_id',
            'group_member_id',
            'id',
            'id'
        );
    }

    public function installments(): HasManyThrough 
    {
        return $this->hasManyThrough(
            Installment::class,
            GroupMember::class,
            'student_id',
            'group_member_id',
            'id',
            'id'
        );
    }

    // Boot method to auto-set created_by and updated_by
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (auth()->check()) {
                $model->created_by = auth()->id();
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }
        });
    }

    /**
     * Get the instructor evaluations received by this student.
     */
    public function instructorEvaluations()
    {
        return $this->hasMany(InstructorEvaluation::class, 'student_id');
    }

    /**
     * Get the student evaluations made by this student.
     */
    public function givenStudentEvaluations()
    {
        return $this->hasMany(StudentEvaluation::class, 'student_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS & MUTATORS
    |--------------------------------------------------------------------------
    */

    // ==================== Accessors ====================

    /**
     * الرصيد الحالي (shortcut)
     */
    public function getBalanceAttribute(): float
    {
        return $this->account?->balance ?? 0;
    }

    /**
     * هل الطالب عنده رصيد موجب؟
     */
    public function getHasPositiveBalanceAttribute(): bool
    {
        return ($this->account?->balance ?? 0) > 0;
    }

    /**
     * تنسيق الرصيد للعرض
     */
    public function getFormattedBalanceAttribute(): string
    {
        $balance = $this->account?->balance ?? 0;
        return number_format($balance, 2) . ' EGP';
    }

    /**
     * Get the lead source label.
     */
    public function getLeadSourceLabelAttribute(): string
    {
        return $this->lead ? LeadSource::labels()[$this->lead->source->value] ?? '' : '';
    }

    public function getTotalPaidAttribute(): float
    {
        return $this->payments()->sum('amount');
    }

        /**
     * المدفوعات المباشرة (كاش/فيزا) للطالب
     */
    public function payments(): HasManyThrough
    {
        return $this->hasManyThrough(
            Payment::class,
            GroupMember::class,
            'student_id',         // Foreign key on group_members
            'group_member_id',    // Foreign key on payments
            'id',                 // Local key on students
            'id'                  // Local key on group_members
        );
    }

    public function getTotalCostAttribute(): float
    {
        return $this->groupMembers()->sum('total_cost');
    }

    public function getRemainingBalanceAttribute(): float
    {
        return max(0, $this->total_cost - $this->total_paid);
    }

    public function isEnrolledIn(Group $group): bool
    {
        return $this->groupMembers()
            ->where('group_id', $group->id)
            ->whereIn('status', ['active', 'suspended'])
            ->exists();
    }

    public function getActiveGroupsCountAttribute(): int
    {
        return $this->groupMembers()
            ->where('status', 'active')
            ->count();
    }

    /*
    |--------------------------------------------------------------------------
    | METHODS
    |--------------------------------------------------------------------------
    */

    /**
     * Check if this student was created from a lead.
     */
    public function isFromLead(): bool
    {
        return ! is_null($this->lead_id);
    }
}
