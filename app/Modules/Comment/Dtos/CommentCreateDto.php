<?php

namespace App\Modules\Comment\Dtos;

use App\Modules\Shared\Base\BaseDto;

class CommentCreateDto extends BaseDto
{
    public function __construct(
        public readonly string $content,
        public readonly int $authorId,
        public readonly int $postId
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            content: $data['content'],
            authorId: $data['author_id'],
            postId: $data['post_id'],
        );
    }

    public function toArray(): array
    {
        return [
            'content'   => $this->content,
            'author_id' => $this->authorId,
            'post_id'   => $this->postId,
        ];
    }
}
