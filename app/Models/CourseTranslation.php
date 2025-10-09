<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseTranslation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'language',
        'field_name',
        'field_value',
    ];

    protected $casts = [
        'language' => 'string',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
