<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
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
}