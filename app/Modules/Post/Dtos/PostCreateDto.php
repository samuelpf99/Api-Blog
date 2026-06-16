<?php

namespace App\Modules\Post\Dtos;

use App\Modules\Shared\Base\BaseDto;

class PostCreateDto extends BaseDto
{
    public function __construct(
        public readonly string $title,
        public readonly string $slug,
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
            slug: $data['slug'],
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
            'slug' => $this->slug,
            'content' => $this->content,
            'state' => $this->state,
            'author_id' => $this->authorId,
            'category_id' => $this->categoryId,
            'tags' => $this->tags,
        ];
    }
}
