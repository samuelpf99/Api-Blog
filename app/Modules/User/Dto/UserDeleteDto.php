<?php

namespace App\Modules\User\Dto;

use App\Modules\Shared\Base\BaseDto;

class UserDeleteDto extends BaseDto
{


    public function __construct(public readonly int $id) {}
    public static function fromRequest(array $data): self
    {
        return new self(id: $data['id']);
    }
}
