<?php

namespace App\Modules\Auth\Exceptions;

use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Traits\LogExceptionTrait;
use Exception;

class AuthServiceException extends Exception implements LogExceptionInterface
{
    use LogExceptionTrait;
}
