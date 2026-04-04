<?php

namespace App\Modules\Category\Dto;

use App\Modules\Shared\Base\BaseDto;

class CategoryUpdateDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,

    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
        ];
    }
}
