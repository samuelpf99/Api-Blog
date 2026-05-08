<?php

namespace App\Modules\Media\Enums;

enum MediaState: string
{

    case Uploading = 'uploading';
    case Error = 'error';
    case Uploaded = 'uploaded';

    public static function arrayNames()
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}
