<?php

namespace App\Modules\Media\Exceptions;

use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Traits\LogExceptionTrait;
use Exception;

class MediaRepositoryException extends Exception implements LogExceptionInterface
{
    use LogExceptionTrait;
}
