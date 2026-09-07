<?php

namespace App\Enums;

enum Languages: string
{
    case AR = 'ar';
    case EN = 'en';

    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function getKeys(): array
    {
        return array_column(self::cases(), 'name');
    }

    /**
     * Get the display name for the language
     */
    public function displayName(): string
    {
        return match ($this) {
            self::EN => 'English',
            self::AR => 'العربية',
        };
    }

    /**
     * Get all language options for forms
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($case) => [$case->value => $case->displayName()])
            ->toArray();
    }

    /**
     * Get the direction for the language
     */
    public function direction(): string
    {
        return match ($this) {
            self::EN => 'ltr',
            self::AR => 'rtl',
        };
    }

    /**
     * Check if the language is RTL
     */
    public function isRtl(): bool
    {
        return $this->direction() === 'rtl';
    }
}
