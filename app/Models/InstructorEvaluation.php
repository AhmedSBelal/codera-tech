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

    protected $casts = [
        'participation_score' => 'integer',
        'understanding_score' => 'integer',
        'homework_completion' => 'integer',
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

    // Accessors
    public function getAverageScoreAttribute(): float
    {
        $scores = array_filter([
            $this->participation_score,
            $this->understanding_score,
            $this->homework_completion,
        ]);

        return count($scores) > 0 ? round(array_sum($scores) / count($scores), 2) : 0;
    }

    public function getPerformanceLevelAttribute(): string
    {
        $avg = $this->average_score;
        
        return match (true) {
            $avg >= 4.5 => 'excellent',
            $avg >= 3.5 => 'good',
            $avg >= 2.5 => 'average',
            $avg >= 1.5 => 'below_average',
            default => 'poor',
        };
    }

    // Business Logic
    public function evaluate(array $scores, string $notes = null): bool
    {
        return $this->update([
            'participation_score' => $scores['participation_score'] ?? null,
            'understanding_score' => $scores['understanding_score'] ?? null,
            'homework_completion' => $scores['homework_completion'] ?? null,
            'instructor_notes' => $notes ?? $this->instructor_notes,
        ]);
    }

    // Scopes
    public function scopeExcellent($query)
    {
        return $query->where('participation_score', '>=', 4)
            ->where('understanding_score', '>=', 4);
    }

    public function scopeNeedsAttention($query)
    {
        return $query->where(function ($q) {
            $q->where('participation_score', '<=', 2)
              ->orWhere('understanding_score', '<=', 2);
        });
    }

}