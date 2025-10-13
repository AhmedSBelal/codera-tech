<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Fortify\TwoFactorAuthenticatable;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'is_active',
        'created_by',
        'updated_by',
        'avatar',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Boot the model and set up event listeners
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically set created_by and updated_by
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->created_by = auth()->id();
                $model->updated_by = auth()->id();
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }
        });
    }

    /**
     * Get the user who created this user
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this user
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the users created by this user
     */
    public function createdUsers()
    {
        return $this->hasMany(User::class, 'created_by');
    }

    /**
     * Get the users updated by this user
     */
    public function updatedUsers()
    {
        return $this->hasMany(User::class, 'updated_by');
    }

    /**
     * Get the full avatar URL
     */
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }

        return asset('defaults/images/user-default.png');
    }

    /**
     * Scope to get only active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get only inactive users
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Check if user has two factor authentication enabled
     */
    public function hasTwoFactorEnabled()
    {
        return !is_null($this->two_factor_secret);
    }

    /**
     * Check if two factor authentication is confirmed
     */
    public function hasEnabledTwoFactorAuthentication()
    {
        return !is_null($this->two_factor_confirmed_at);
    }

    /**
     * Replace the given recovery codes.
     *
     * @param  array  $codes
     * @return void
     */
    public function replaceRecoveryCodes(array $codes)
    {
        $this->forceFill([
            'two_factor_recovery_codes' => encrypt(json_encode($codes)),
        ])->save();
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmailNotification);
    }

    /**
     * Get the branches associated with this user
     */
    public function branches()
    {
        return $this->belongsToMany(Branch::class, 'branch_user')
            ->withTimestamps();
    }

    /**
     * Check if user belongs to a specific branch
     */
    public function belongsToBranch($branchId)
    {
        return $this->branches()->where('branch_id', $branchId)->exists();
    }

    /**
     * Check if user belongs to any of the given branches
     */
    public function belongsToAnyBranch(array $branchIds)
    {
        return $this->branches()->whereIn('branch_id', $branchIds)->exists();
    }

    /**
     * Scope to filter users by branch
     */
    public function scopeInBranch($query, $branchId)
    {
        return $query->whereHas('branches', function ($q) use ($branchId) {
            $q->where('branch_id', $branchId);
        });
    }


    /**
     * Get the staff profile associated with this user
     */
    public function staffProfile()
    {
        return $this->hasOne(StaffProfile::class);
    }

    /**
     * Get staff profile with translations
     */
    public function getStaffProfileAttribute()
    {
        return $this->staffProfile()->with('translations')->first();
    }

     /**
     * Get the instructor evaluations made by this user (instructor).
     */
    public function givenInstructorEvaluations()
    {
        return $this->hasMany(InstructorEvaluation::class, 'instructor_id');
    }

    /**
     * Get the student evaluations received by this user (instructor).
     */
    public function receivedStudentEvaluations()
    {
        return $this->hasMany(StudentEvaluation::class, 'instructor_id');
    }

}