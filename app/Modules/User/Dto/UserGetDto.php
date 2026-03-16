<?php

namespace App\Modules\User\Dto;

use App\Modules\Shared\Base\BaseDto;

class UserGetDto extends BaseDto
{


    public function __construct(public readonly int $id, public readonly array $with, public readonly array $counts) {}
    public static function fromRequest(array $data): self
    {
        return new self(id: $data['id'], with: $data['with'], counts: $data['counts']);
    }
}
