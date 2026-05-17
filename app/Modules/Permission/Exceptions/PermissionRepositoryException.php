<?php

namespace App\Modules\Permission\Exceptions;

use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Traits\LogExceptionTrait;
use Exception;

class PermissionRepositoryException extends Exception implements LogExceptionInterface
{
    use LogExceptionTrait;
}
