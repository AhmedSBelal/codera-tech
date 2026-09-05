<?php

namespace App\Enums;

enum BackupStatus: string
{
    case Pending = 'pending';
    case Processing = 'processing';
    case Completed = 'completed';
    case Failed = 'failed';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::Pending => __('enums.backup-statuses.pending'),
            self::Processing => __('enums.backup-statuses.processing'),
            self::Completed => __('enums.backup-statuses.completed'),
            self::Failed => __('enums.backup-statuses.failed'),
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'secondary',
            self::Processing => 'info',
            self::Completed => 'success',
            self::Failed => 'danger',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Pending => 'clock',
            self::Processing => 'loader', // يمكنك استخدام 'refresh' مع كلاس spin في الـ Blade إذا أردت
            self::Completed => 'circle-check',
            self::Failed => 'circle-x',
        };
    }

    public function badge(): string
    {
        // ملاحظة خاصة لحالة المعالجة لإضافة حركة الدوران للأيقونة
        $iconClass = $this === self::Processing ? 'ti ti-loader animate-spin me-1' : 'ti ti-' . $this->icon() . ' me-1';
        
        return '<span class="badge bg-' . $this->color() . '-lt text-' . $this->color() . '">' .
               '<i class="' . $iconClass . '"></i>' .
               $this->label() .
               '</span>';
    }
}