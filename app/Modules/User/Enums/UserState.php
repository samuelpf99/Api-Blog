<?php

namespace App\Modules\User\Enums;

enum UserState: string
{
    case Active    = 'active';
    case Inactive  = 'inactive';
    case Banned = 'banned';

    public static function arrayNames()
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}
