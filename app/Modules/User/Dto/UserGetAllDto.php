<?php

namespace App\Modules\User\Dto;

use App\Modules\Shared\Base\BaseDto;

class UserGetAllDto extends BaseDto
{


    public function __construct(public readonly array $with, public readonly int $limit, public readonly int $offset, public readonly array $counts, public readonly string $orderby, public readonly string $direction, public readonly array $filters) {}
    public static function fromRequest(array $data): self
    {
        return new self(with: $data['with'], counts: $data['counts'], limit: $data['limit'], offset: $data['offset'], orderby: $data['orderby'], direction: $data['direction'], filters: $data['filters']);
    }
}
