<?php

namespace App\Modules\Media\Enums;

enum MediaState: string
{
    case UPLOADING = 'uploading';
    case ERROR = 'error';
    case UPLOADED = 'uploaded';

    public static function arrayNames()
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
