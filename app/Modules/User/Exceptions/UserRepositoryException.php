<?php

namespace App\Modules\User\Exceptions;

use App\Modules\Shared\Interfaces\LogExceptionInterface;
use App\Modules\Shared\Traits\LogExceptionTrait;
use Exception;

class UserRepositoryException extends Exception implements LogExceptionInterface
{

    use LogExceptionTrait;
}
