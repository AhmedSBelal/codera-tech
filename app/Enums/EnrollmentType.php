<?php

namespace App\Enums;

enum EnrollmentType: string
{
    case Group   = 'group';
    case Private = 'private';

    public function label(): string
    {
        return __('enums.enrollment-type.' . $this->value);
    }

    public function badge(): string
    {
        return match ($this) {
            self::Group   => '<span class="badge bg-blue-lt">' . $this->label() . '</span>',
            self::Private => '<span class="badge bg-purple-lt">' . $this->label() . '</span>',
        };
    }
}