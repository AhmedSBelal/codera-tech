<?php

namespace App\Models;

use App\Enums\BackupStatus;
use App\Enums\BackupType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Backup extends Model
{
    use HasFactory;

    // الحقول المسموح بتعبئتها جماعياً (Mass Assignment)
    protected $fillable = [
        'filename',
        'disk',
        'path',
        'size',
        'db_size',
        'type',
        'status',
    ];

    // تحويل أنواع البيانات تلقائياً
    protected $casts = [
        'type' => BackupType::class,
        'status' => BackupStatus::class,
        'size' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getStatusLabelAttribute(): string
    {
        return $this->status?->label() ?? __('dashboard.groups.index.unknown');
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type?->label() ?? __('dashboard.groups.index.unknown');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', BackupStatus::Completed);
    }
}
