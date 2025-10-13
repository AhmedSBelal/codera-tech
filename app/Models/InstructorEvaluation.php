<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstructorEvaluation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'lecture_id',
        'instructor_id',
        'student_id',
        'participation_score',
        'understanding_score',
        'homework_completion',
        'instructor_notes',
    ];

    // العلاقات
    public function lecture()
    {
        return $this->belongsTo(Lecture::class);
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}