<?php

namespace App\Modules\PostReaction\Dtos;

use App\Modules\PostReaction\Models\PostReaction;
use App\Modules\Shared\Base\BaseDto;

class PostReactionGetDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly array $with,
        public readonly array $counts,
        public ?int $_authorId = null
    ) {
        $this->_authorId = PostReaction::select('author_id')->findOrFail($this->id)->author_id;
    }

    public static function fromArray(array $data): self
    {

        return new self(
            id: $data['id'],
            with: $data['with'] ?? [],
            counts: $data['counts'] ?? [],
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
