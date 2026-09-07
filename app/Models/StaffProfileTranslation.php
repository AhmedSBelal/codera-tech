<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StaffProfileTranslation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'staff_profile_id',
        'language',
        'field_name',
        'field_value',
    ];

    protected $casts = [
        'language' => 'string',
    ];

    public function staffProfile()
    {
        return $this->belongsTo(StaffProfile::class);
    }
}
