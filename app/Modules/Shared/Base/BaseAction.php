<?php

namespace App\Modules\Shared\Base;

abstract class BaseAction
{
    /**
     * @param mixed $input
     * @return mixed
     */
    abstract public function execute(mixed $input): mixed;
}
