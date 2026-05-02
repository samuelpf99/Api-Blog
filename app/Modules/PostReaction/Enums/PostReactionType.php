<?php

namespace App\Modules\PostReaction\Enums;

enum PostReactionType: string
{
    case Like = 'like';
    case Love = 'love';
    case HAHA = 'haha';

    public static function arrayNames()
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
