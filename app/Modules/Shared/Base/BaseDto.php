<?php

namespace App\Modules\Shared\Base;

abstract class BaseDto
{
    abstract public static function fromArray(array $data): self;

    abstract public function toArray(): array;
}
