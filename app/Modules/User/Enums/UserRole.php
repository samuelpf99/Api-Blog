<?php

namespace App\Modules\User\Enums;

enum UserRole: string
{
    case Reader  = 'reader';
    case Author  = 'author';
    case Admin = 'admin';

    public static function arrayNames()
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}
