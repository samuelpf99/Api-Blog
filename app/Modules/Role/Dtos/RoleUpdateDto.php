<?php

namespace App\Modules\Role\Dtos;

use App\Modules\Shared\Base\BaseDto;

class RoleUpdateDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly array $permissions,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            permissions: $data['permissions'],
        );
    }

    public function toArray(): array
    {
        return [
            'permissions' => $this->permissions,
        ];
    }
}
