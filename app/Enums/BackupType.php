<?php

namespace App\Enums;

enum BackupType: string
{
    case Full = 'full';
    case DatabaseOnly = 'database_only';
    case FilesOnly = 'files_only';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::Full => __('enums.backup-types.full'),
            self::DatabaseOnly => __('enums.backup-types.database_only'),
            self::FilesOnly => __('enums.backup-types.files_only'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Full => 'primary',
            self::DatabaseOnly => 'warning',
            self::FilesOnly => 'info',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Full => 'database-export',
            self::DatabaseOnly => 'database',
            self::FilesOnly => 'folder',
        };
    }

    public function badge(): string
    {
        return '<span class="badge bg-' . $this->color() . '-lt text-' . $this->color() . '">' .
               '<i class="ti ti-' . $this->icon() . ' me-1"></i>' .
               $this->label() .
               '</span>';
    }
}