<?php

namespace App\Modules\Shared\Base;

abstract class BaseAction
{
    abstract public function execute(mixed $input): mixed;
}
