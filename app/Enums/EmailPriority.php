<?php

namespace App\Enums;

enum EmailPriority :string
{
    
    case Low = 'low';
    case Normal = 'normal';
    case High =  'high';

    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function getKeys(): array
    {
        return array_column(self::cases(), 'name');
    }
    
}
