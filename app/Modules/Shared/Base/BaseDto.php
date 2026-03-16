<?php

namespace App\Modules\Shared\Base;

abstract class BaseDto
{
    abstract static function fromRequest(array $data): self;
}
