<?php

namespace App\Models;

use App\Enums\MarketingCampaignStatus;
use App\Models\Payment; // ✅ إضافة هذا السطر ضروري
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MarketingCampaign extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'course_id',
        'branch_id',
        'start_date',
        'end_date',
        'budget',
        'status',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
        'status' => MarketingCampaignStatus::class,
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'campaign_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ✅ ملاحظة: دوال Accessors التالية ممتازة لاستخدامها في صفحة الـ Show
    // لكن في صفحة الـ Index، نحن نستخدم withSum في الـ Controller للأداء الأفضل.
    
    public function getTotalSpentAttribute(): float
    {
        return $this->expenses()->sum('amount');
    }

    public function getRemainingBudgetAttribute(): float
    {
        return max(0, $this->budget - $this->total_spent);
    }

    public function getGeneratedRevenueAttribute(): float
    {
        return Payment::whereHas('groupMember.student', function ($q) {
            $q->where('campaign_id', $this->id);
        })->sum('amount');
    }

    public function getRoiPercentageAttribute(): float
    {
        $spent = $this->total_spent;
        if ($spent == 0) return 0;
        return round((($this->generated_revenue - $spent) / $spent) * 100, 2);
    }
}