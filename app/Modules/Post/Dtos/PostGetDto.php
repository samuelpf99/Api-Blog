<?php

namespace App\Modules\Post\Dtos;

use App\Models\Post;
use App\Modules\Shared\Base\BaseDto;

class PostGetDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly array $with,
        public readonly array $counts,
        public readonly int $authorId
    ) {}

    public static function fromArray(array $data): self
    {
        $post = Post::select('author_id')->findOrFail($data['id']);

        return new self(
            id: $data['id'],
            with: $data['with'] ?? [],
            counts: $data['counts'] ?? [],
            authorId: $post->author_id
        );
    }

    public function toArray(): array
    {
        return [
            'id'       => $this->id,
            'with'     => $this->with,
            'counts'   => $this->counts,
            'authorId' => $this->authorId,
        ];
    }
}
