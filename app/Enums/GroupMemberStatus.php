<?php

namespace App\Enums;

enum GroupMemberStatus: string
{
    case Active = 'active';
    case Left = 'left';
    case Completed = 'completed';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
