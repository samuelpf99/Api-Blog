<?php

namespace App\Modules\User\Dtos;

use App\Modules\Shared\Base\BaseDto;

class UserDeleteDto extends BaseDto
{
    public function __construct(public readonly int $id) {}

    public static function fromArray(array $data): self
    {
        return new self(id: $data['id']);
    }

    public function toArray(): array
    {
        return ['id' => $this->id];
    }
}
