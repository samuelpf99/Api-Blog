<?php

namespace App\Modules\User\Enums;

enum UserState: string
{
    case Active    = 'active';
    case Inactive  = 'inactive';
    case Suspended = 'suspended';
}
