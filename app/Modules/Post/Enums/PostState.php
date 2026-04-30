<?php

namespace App\Modules\Post\Enums;

enum PostState: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Unpublished = 'unpublished';

    public static function arrayNames()
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
