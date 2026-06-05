<?php

namespace App\Modules\PostReaction\Dtos;

use App\Modules\PostReaction\Models\PostReaction;
use App\Modules\Shared\Base\BaseDto;

class PostReactionDeleteDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public ?int $_authorId = null
    ) {
        $this->_authorId = PostReaction::select('author_id')->findOrFail($this->id)->author_id;
    }

    public static function fromArray(array $data): self
    {

        return new self(id: $data['id']);
    }

    public function toArray(): array
    {
        return ['id' => $this->id];
    }
}
