<?php

namespace App\Modules\Auth\Exceptions;

use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Traits\LogExceptionTrait;
use Exception;

class UserLogoutActionException extends Exception implements LogExceptionInterface
{
    use LogExceptionTrait;
}
