<?php

namespace App\Modules\Role\Dtos;

use App\Modules\Shared\Base\BaseDto;

class RoleGetDto extends BaseDto
{
    public function __construct(public readonly int $id, public readonly array $with, public readonly array $counts) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            with: $data['with'],
            counts: $data['counts'],
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'with' => $this->with,
            'counts' => $this->counts,
        ];
    }
}
