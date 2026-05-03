<?php

namespace App\Modules\Post\Dtos;

use App\Models\PostReaction;
use App\Modules\Shared\Base\BaseDto;

class PostTagsDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly array $tags,
        public ?int $_authorId = null
    ) {
        $this->_authorId = PostReaction::select('author_id')->findOrFail($this->id)->author_id;
    }

    public static function fromArray(array $data): self
    {

        return new self(
            id: $data['id'],
            tags: $data['tags']

        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'tags' => $this->tags,
        ];
    }
}
