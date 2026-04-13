<?php

namespace App\Modules\Category\Dtos;

use App\Modules\Shared\Base\BaseDto;

class CategoryGetAllDto extends BaseDto
{
    public function __construct(
        public readonly array $with,
        public readonly int $limit,
        public readonly int $offset,
        public readonly array $counts,
        public readonly string $orderby,
        public readonly string $direction,
        public readonly array $filters
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            with: $data['with'],
            counts: $data['counts'],
            limit: $data['limit'],
            offset: $data['offset'],
            orderby: $data['orderby'],
            direction: $data['direction'],
            filters: $data['filters'],
        );
    }

    public function toArray(): array
    {
        return [
            'with'      => $this->with,
            'counts'    => $this->counts,
            'limit'     => $this->limit,
            'offset'    => $this->offset,
            'orderby'   => $this->orderby,
            'direction' => $this->direction,
            'filters'   => $this->filters,
        ];
    }
}
