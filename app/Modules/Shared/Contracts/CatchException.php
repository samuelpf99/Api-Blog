<?php

namespace App\Modules\Shared\Contracts;

use Closure;

interface CatchExceptionInterface
{

    public function catchException(Closure $operation);
}
