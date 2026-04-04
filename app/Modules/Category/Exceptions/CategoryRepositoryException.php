<?php

namespace App\Modules\Category\Exceptions;

use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Traits\LogExceptionTrait;
use Exception;

class CategoryRepositoryException extends Exception implements LogExceptionInterface
{
    use LogExceptionTrait;
}
