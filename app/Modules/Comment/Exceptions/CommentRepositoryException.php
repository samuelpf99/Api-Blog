<?php

namespace App\Modules\Comment\Exceptions;

use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Traits\LogExceptionTrait;
use Exception;

class CommentRepositoryException extends Exception implements LogExceptionInterface
{
    use LogExceptionTrait;
}
