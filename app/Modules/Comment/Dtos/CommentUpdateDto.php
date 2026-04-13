<?php

namespace App\Modules\Comment\Dtos;

use App\Modules\Shared\Base\BaseDto;

class CommentUpdateDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $content,
        public readonly ?int $authorId,
        public readonly ?int $postId
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            content: $data['content'] ?? null,
            authorId: $data['author_id'] ?? null,
            postId: $data['post_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        $data = [
            'content'       => $this->content,
            'authorId'      => $this->authorId,
            'post_id'       => $this->postId,
        ];

        return array_filter($data, fn ($v) => ! is_null($v));
    }
}
