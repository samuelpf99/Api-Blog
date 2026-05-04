<?php

namespace App\Modules\Media\Dtos;

use App\Modules\Shared\Base\BaseDto;

class MediaCreateDto extends BaseDto
{
    public function __construct(
        public readonly string $title,
        public readonly string $content,
        public readonly string $state,
        public readonly int $authorId,
        public readonly int $categoryId,
        public readonly array $tags
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            title: $data['title'],
            content: $data['content'],
            state: $data['state'],
            authorId: $data['author_id'],
            categoryId: $data['category_id'],
            tags: $data['tags']
        );
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'content' => $this->content,
            'state' => $this->state,
            'author_id' => $this->authorId,
            'category_id' => $this->categoryId,
            'tags' => $this->tags,
        ];
    }
}
