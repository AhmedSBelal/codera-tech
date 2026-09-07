<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroupTranslation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'group_id',
        'language',
        'field_name',
        'field_value',
    ];

    protected $casts = [
        'language' => 'string',
    ];

    // Constants for translatable fields
    const FIELD_NAME = 'name';

    const FIELD_NOTES = 'notes';

    const FIELD_DESCRIPTION = 'description';

    const FIELD_MATERIALS = 'materials';

    // Relationships
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    // Scopes
    public function scopeByLanguage(Builder $query, string $language): Builder
    {
        return $query->where('language', $language);
    }

    public function scopeByField(Builder $query, string $field): Builder
    {
        return $query->where('field_name', $field);
    }

    public function scopeByGroup(Builder $query, $groupId): Builder
    {
        return $query->where('group_id', $groupId);
    }

    // Helper methods
    public static function getTranslatableFields(): array
    {
        return [
            self::FIELD_NAME,
            self::FIELD_NOTES,
            self::FIELD_DESCRIPTION,
            self::FIELD_MATERIALS,
        ];
    }
}
