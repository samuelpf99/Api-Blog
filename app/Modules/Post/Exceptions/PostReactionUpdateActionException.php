<?php

namespace App\Modules\Post\Exceptions;

use App\Modules\Shared\Contracts\LogExceptionInterface;
use App\Modules\Shared\Traits\LogExceptionTrait;
use Exception;

class PostReactionUpdateActionException extends Exception implements LogExceptionInterface
{
    use LogExceptionTrait;
   
}
