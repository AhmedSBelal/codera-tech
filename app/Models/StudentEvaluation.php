<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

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
        'evaluation_token',
        'token_expires_at',
        'submitted_at',
    ];

    protected $casts = [
        'clarity_score' => 'integer',
        'engagement_score' => 'integer',
        'time_management_score' => 'integer',
        'overall_satisfaction' => 'integer',
        'token_expires_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    // ✅ Boot method لتوليد token تلقائياً
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($evaluation) {
            if (empty($evaluation->evaluation_token)) {
                $evaluation->evaluation_token = Str::random(64);
                $evaluation->token_expires_at = now()->addDays(7); // صالح لمدة 7 أيام
            }
        });
    }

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

    // Accessors
    public function getAverageScoreAttribute(): float
    {
        $scores = array_filter([
            $this->clarity_score,
            $this->engagement_score,
            $this->time_management_score,
            $this->overall_satisfaction,
        ]);

        return count($scores) > 0 ? round(array_sum($scores) / count($scores), 2) : 0;
    }

    public function getIsSubmittedAttribute(): bool
    {
        return $this->submitted_at !== null;
    }

    public function getIsTokenValidAttribute(): bool
    {
        return $this->token_expires_at && $this->token_expires_at->isFuture();
    }

    // Business Logic
    public function submit(array $scores, ?string $feedback = null): bool
    {
        return $this->update([
            'clarity_score' => $scores['clarity_score'] ?? null,
            'engagement_score' => $scores['engagement_score'] ?? null,
            'time_management_score' => $scores['time_management_score'] ?? null,
            'overall_satisfaction' => $scores['overall_satisfaction'] ?? null,
            'student_feedback' => $feedback,
            'submitted_at' => now(),
        ]);
    }

    public function regenerateToken(): string
    {
        $newToken = Str::random(64);
        $this->update([
            'evaluation_token' => $newToken,
            'token_expires_at' => now()->addDays(7),
        ]);

        return $newToken;
    }

    // Scopes
    public function scopeSubmitted($query)
    {
        return $query->whereNotNull('submitted_at');
    }

    public function scopePending($query)
    {
        return $query->whereNull('submitted_at');
    }

    public function scopeWithValidToken($query)
    {
        return $query->where('token_expires_at', '>', now());
    }
}
