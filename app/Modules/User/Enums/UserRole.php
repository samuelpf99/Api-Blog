<?php

namespace App\Modules\User\Enums;

enum UserRole: string
{
    case GUEST = 'guest';
    case MEMBER = 'member';
    case AUTHOR = 'author';
    case ADMIN = 'admin';

    public static function arrayNames()
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
