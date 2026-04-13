<?php

namespace App\Modules\Post\Dtos;

use App\Modules\Shared\Base\BaseDto;

class PostUpdateDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $title,
        public readonly ?string $content,
        public readonly ?string $state,
        public readonly ?string $authorId
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            title: $data['title'] ?? null,
            content: $data['content'] ?? null,
            state: $data['state'] ?? null,
            authorId: $data['author_id'] ?? null,
        );
    }

    public function toArray(): array
    {
        $data = [
            'title'       => $this->title,
            'content'     => $this->content,
            'state'       => $this->state,
            'author_id'    => $this->authorId,
        ];

        return array_filter($data, fn($v) => ! is_null($v));
    }
}
