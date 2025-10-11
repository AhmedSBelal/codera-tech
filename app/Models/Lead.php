<?php

namespace App\Models;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'assigned_to',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'source' => LeadSource::class,
        'status' => LeadStatus::class,
        'branch_id' => 'integer',
        'interested_course_id' => 'integer',
        'assigned_to' => 'integer',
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
     * Get the student this lead is assigned to.
     */
    public function assignedStudent()
    {
        return $this->belongsTo(Student::class, 'assigned_to');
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
        return LeadSource::labels()[$this->source->value] ?? $this->source->value;
    }
}