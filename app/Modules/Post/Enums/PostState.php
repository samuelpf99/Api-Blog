<?php

namespace App\Modules\Post\Enums;

enum PostState: string
{
    case Active    = 'active';
    case Inactive  = 'inactive';
    case Suspended = 'suspended';
}
