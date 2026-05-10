<?php

namespace App\Modules\Shared\Exceptions;

use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Traits\LogExceptionTrait;
use Exception;

class FileSystemServiceException extends Exception implements LogExceptionInterface
{
    use LogExceptionTrait;
}
