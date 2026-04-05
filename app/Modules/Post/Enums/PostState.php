<?php

namespace App\Modules\Post\Enums;

enum PostState: string
{
    case Draft       = 'draft';
    case Published   = 'published';
    case Unpublished = 'unpublished';
}
