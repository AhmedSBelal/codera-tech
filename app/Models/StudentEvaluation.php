<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentEvaluation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'lecture_id',
        'student_id',
        'instructor_id',
        'clarity_score',
        'engagement_score',
        'time_management_score',
        'overall_satisfaction',
        'student_feedback',
    ];

    // العلاقات
    public function lecture()
    {
        return $this->belongsTo(Lecture::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
}