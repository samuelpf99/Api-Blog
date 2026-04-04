<?php

namespace App\Modules\Tag\Exceptions;

use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Traits\LogExceptionTrait;
use Exception;

class TagRepositoryException extends Exception implements LogExceptionInterface
{
    use LogExceptionTrait;
}
