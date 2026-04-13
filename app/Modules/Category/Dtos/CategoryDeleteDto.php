<?php

namespace App\Modules\Category\Dtos;

use App\Modules\Shared\Base\BaseDto;

class CategoryDeleteDto extends BaseDto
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
