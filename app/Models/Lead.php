<?php

namespace App\Models;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'branch_id',
        'full_name',
        'email',
        'phone',
        'interested_course_id',
        'preferred_mode',
        'source',
        'message',
        'status',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => LeadStatus::class,
        'branch_id' => 'integer',
        'interested_course_id' => 'integer',
        'created_by' => 'integer',
        'updated_by' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
     * Get the branch this lead belongs to.
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get the course the lead is interested in.
     */
    public function interestedCourse()
    {
        return $this->belongsTo(Course::class, 'interested_course_id');
    }

    /**
     * Get the user who created the lead.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the lead.
     */
    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the student created from this lead.
     */
    public function student()
    {
        return $this->hasOne(Student::class, 'lead_id');
    }

    public function campaign(): BelongsTo {
        return $this->belongsTo(MarketingCampaign::class, 'campaign_id');
    }

    public function source(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\LeadSource::class, 'source_id');
    }


    /*
    |--------------------------------------------------------------------------
    | ACCESSORS & MUTATORS (Optional but useful)
    |--------------------------------------------------------------------------
    */

    /**
     * Get the human-readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return LeadStatus::labels()[$this->status->value] ?? $this->status->value;
    }

    /**
     * Get the human-readable source label.
     */
    public function getSourceLabelAttribute(): string
    {
        return $this->source?->name ?? '—';
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Scope a query to only include enrolled leads.
     */
    public function scopeEnrolled($query)
    {
        return $query->where('status', LeadStatus::Enrolled);
    }

    /**
     * Scope a query to only include leads that are not enrolled.
     */
    public function scopeNotEnrolled($query)
    {
        return $query->where('status', '!=', LeadStatus::Enrolled);
    }

    /*
    |--------------------------------------------------------------------------
    | METHODS
    |--------------------------------------------------------------------------
    */

    /**
     * Check if the lead can be converted to a student.
     */
    public function canBeConverted(): bool
    {
        return $this->status !== LeadStatus::Enrolled && !$this->student;
    }

    /**
     * Convert the lead to a student.
     */
    public function convertToStudent(): Student
    {
        if (!$this->canBeConverted()) {
            throw new \Exception('This lead cannot be converted to a student.');
        }

        return DB::transaction(function () {
            // Create a new student from the lead data
            $student = Student::create([
                'name' => $this->full_name,
                'email' => $this->email,
                'phone' => $this->phone,
                'is_active' => true,
                'lead_id' => $this->id,
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            // Create a student profile if the lead has an interested course
            if ($this->interested_course_id) {
                $student->profile()->create([
                    'course_id' => $this->interested_course_id,
                    'branch_id' => $this->branch_id,
                    'preferred_mode' => $this->preferred_mode,
                    'notes' => $this->message,
                ]);
            }

            // If the lead has a branch, associate it with the student
            if ($this->branch_id) {
                $student->branches()->attach($this->branch_id);
            }

            // Update the lead status to enrolled
            $this->update([
                'status' => LeadStatus::Enrolled,
                'updated_by' => auth()->id(),
            ]);

            return $student;
        });
    }
}