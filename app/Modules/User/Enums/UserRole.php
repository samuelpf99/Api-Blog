<?php

namespace App\Modules\User\Enums;

enum UserRole: string
{   
    case Reader  = 'reader';
    case Author  = 'author';
    case Admin = 'admin';

}
