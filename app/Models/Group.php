<?php

namespace App\Models;

use App\Enums\DeliveryMode;
use App\Enums\GroupMemberStatus;
use App\Enums\GroupStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Group extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'branch_id',
        'code',
        'delivery_mode',
        'capacity',
        'start_date',
        'end_date',
        'status',
        'assigned_instructor_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'capacity' => 'integer',
        'delivery_mode' => DeliveryMode::class,
        'status' => GroupStatus::class,

    ];

    // Constants for status
    const STATUS_PLANNED = 'planned';

    const STATUS_ACTIVE = 'active';

    const STATUS_COMPLETED = 'completed';

    const STATUS_CANCELLED = 'cancelled';

    const STATUS_POSTPONED = 'postponed';

    // Constants for delivery mode
    const DELIVERY_ONLINE = 'online';

    const DELIVERY_OFFLINE = 'offline';

    const DELIVERY_HYBRID = 'hybrid';

    // Relationships
    public function translations()
    {
        return $this->hasMany(GroupTranslation::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'assigned_instructor_id');
    }

    public function schedules()
    {
        return $this->hasMany(GroupSchedule::class);
    }

    public function lectures()
    {
        return $this->hasMany(Lecture::class);
    }

    public function members()
    {
        return $this->hasMany(GroupMember::class);
    }

    public function activeMembers()
    {
        return $this->members()->where('status', GroupMemberStatus::Active);
    }

    public function payments()
    {
        // عشان تجيب كل فلوس الجروب ده
        return $this->hasManyThrough(Payment::class, GroupMember::class);
    }

    /**
     * Get all instructor evaluations for this group through its lectures.
     */
    public function instructorEvaluations()
    {
        return $this->hasManyThrough(InstructorEvaluation::class, Lecture::class);
    }

    /**
     * Get all student evaluations for this group through its lectures.
     */
    public function studentEvaluations()
    {
        return $this->hasManyThrough(StudentEvaluation::class, Lecture::class);
    }

    public function discounts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\GroupDiscount::class);
    }

    // Translation helper methods
    public function getTranslation($field, $language = null)
    {
        $language = $language ?? app()->getLocale() ?? 'ar';

        // ✅ السحر هنا: التحقق مما إذا كانت العلاقة محملة مسبقاً في الذاكرة
        $translationsCollection = $this->relationLoaded('translations')
            ? $this->translations
            : $this->translations()->get(); // Fallback في حالة عدم التحميل المسبق

        // البحث في الـ Collection (بدون Query جديد)
        $translation = $translationsCollection->firstWhere(function ($t) use ($field, $language) {
            return $t->field_name === $field && $t->language === $language;
        });

        // Fallback للغة العربية إذا لم توجد ترجمة للغة الحالية
        if (! $translation && $language !== 'ar') {
            $translation = $translationsCollection->firstWhere(function ($t) use ($field) {
                return $t->field_name === $field && $t->language === 'ar';
            });
        }

        return $translation ? $translation->field_value : null;
    }

    public function setTranslation($field, $value, $language = 'ar')
    {
        return $this->translations()->updateOrCreate(
            ['field_name' => $field, 'language' => $language],
            ['field_value' => $value]
        );
    }

    // Accessor methods
    public function getNameAttribute()
    {
        return $this->getTranslation('name');
    }

    public function getNotesAttribute()
    {
        return $this->getTranslation('notes');
    }

    // Helper methods
    public function getCapacityRemainingAttribute()
    {
        return $this->capacity - $this->activeMembers()->count();
    }

    public function getIsFullAttribute()
    {
        return $this->capacity_remaining <= 0;
    }

    public function getDurationInDaysAttribute()
    {
        if (! $this->end_date) {
            return null;
        }

        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function getDeliveryModeLabelAttribute()
    {
        return match ($this->delivery_mode) {
            self::DELIVERY_ONLINE => __('groups.delivery_modes.online'),
            self::DELIVERY_OFFLINE => __('groups.delivery_modes.offline'),
            self::DELIVERY_HYBRID => __('groups.delivery_modes.hybrid'),
            default => $this->delivery_mode,
        };
    }

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            self::STATUS_PLANNED => __('enums.group-status.planned'),
            self::STATUS_ACTIVE => __('enums.group-status.active'),
            self::STATUS_COMPLETED => __('enums.group-status.completed'),
            self::STATUS_CANCELLED => __('enums.group-status.cancelled'),
            self::STATUS_POSTPONED => __('enums.group-status.postponed'),
            default => $this->status,
        };
    }

    // Scopes
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopePlanned(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PLANNED);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    public function scopeByDeliveryMode(Builder $query, string $mode): Builder
    {
        return $query->where('delivery_mode', $mode);
    }

    public function scopeStartingAfter(Builder $query, $date): Builder
    {
        return $query->where('start_date', '>=', $date);
    }

    public function scopeStartingBefore(Builder $query, $date): Builder
    {
        return $query->where('start_date', '<=', $date);
    }

    public function scopeByInstructor(Builder $query, $instructorId): Builder
    {
        return $query->where('assigned_instructor_id', $instructorId);
    }

    public function scopeByBranch(Builder $query, $branchId): Builder
    {
        return $query->where('branch_id', $branchId);
    }

    public function scopeByCourse(Builder $query, $courseId): Builder
    {
        return $query->where('course_id', $courseId);
    }

    // Business logic methods
    public function canEnrollStudent($studentId): bool
    {
        // Check if student is already a member
        if ($this->members()->where('student_id', $studentId)->exists()) {
            return false;
        }

        // Check if group is full
        if ($this->is_full) {
            return false;
        }

        // Check if group is active
        if (! in_array($this->status, [self::STATUS_PLANNED, self::STATUS_ACTIVE])) {
            return false;
        }

        // Check if group has already started (optional based on business rules)
        if ($this->start_date->isPast() && $this->status === self::STATUS_ACTIVE) {
            // You might want to allow late enrollment or not
            // return false;
        }

        return true;
    }

    public function enrollStudent($studentId, $status = GroupMember::STATUS_ACTIVE): GroupMember
    {
        if (! $this->canEnrollStudent($studentId)) {
            throw new \Exception('Cannot enroll student in this group');
        }

        return $this->members()->create([
            'student_id' => $studentId,
            'status' => $status,
            'joined_at' => now(),
        ]);
    }

    public function removeStudent($studentId): bool
    {
        $member = $this->members()->where('student_id', $studentId)->first();

        if (! $member) {
            return false;
        }

        $member->update([
            'status' => GroupMember::STATUS_LEFT,
            'left_at' => now(),
        ]);

        return true;
    }

    public function getNextSchedule(): ?GroupSchedule
    {
        $now = Carbon::now();
        $currentDayOfWeek = $now->dayOfWeek; // 0=Sunday, 6=Saturday
        $currentTime = $now->format('H:i:s');

        // Find the next schedule from today onwards
        return $this->schedules()
            ->where(function ($query) use ($currentDayOfWeek, $currentTime) {
                $query->where('day_of_week', '>', $currentDayOfWeek)
                    ->orWhere(function ($query) use ($currentDayOfWeek, $currentTime) {
                        $query->where('day_of_week', $currentDayOfWeek)
                            ->where('start_time', '>', $currentTime);
                    });
            })
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->first();
    }
}
