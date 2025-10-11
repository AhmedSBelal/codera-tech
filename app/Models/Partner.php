<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Partner extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'type',
        'notes',
        'facebook_url',
        'instagram_url',
        'linkedin_url',
        'tiktok_url',
        'website_url',
        'is_active',
        'created_by',
        'updated_by',
    ];

    // العلاقة مع المستخدم الذي أنشأ الشريك
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // العلاقة مع المستخدم الذي عدّل الشريك
    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // العلاقة مع الـ Leads
    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
