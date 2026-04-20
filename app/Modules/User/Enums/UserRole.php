<?php

namespace App\Modules\User\Enums;

enum UserRole: string
{
    case Reader  = 'reader';
    case Author  = 'author';
    case Admin = 'admin';

    public static function reader(): string
    {
        return self::Reader->value;
    }
    public static function author(): string
    {
        return self::Author->value;
    }
    public static function admin(): string
    {
        return self::Admin->value;
    }

    public static function arrayNames()
    {
       return array_map(fn($case) => $case->value, self::cases());
    }
}
