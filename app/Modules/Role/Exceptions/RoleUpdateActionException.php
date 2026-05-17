<?php

namespace App\Modules\Role\Exceptions;

use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Traits\LogExceptionTrait;
use Exception;

class RoleUpdateActionException extends Exception implements LogExceptionInterface
{
    use LogExceptionTrait;
}
