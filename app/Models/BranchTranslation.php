<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BranchTranslation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'branch_id',
        'language',
        'field_name',
        'field_value',
    ];

    protected $casts = [
        'language' => 'string',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
