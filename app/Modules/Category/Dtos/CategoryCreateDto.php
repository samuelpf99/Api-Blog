<?php

namespace App\Modules\Category\Dtos;

use App\Modules\Shared\Base\BaseDto;

class CategoryCreateDto extends BaseDto
{
    public function __construct(
        public readonly string $name,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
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
