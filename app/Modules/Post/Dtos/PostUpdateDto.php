<?php

namespace App\Modules\Post\Dtos;

use App\Modules\Post\Models\Post;
use App\Modules\Shared\Base\BaseDto;

class PostUpdateDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $title,
        public readonly ?string $content,
        public readonly ?string $state,
        public readonly ?int $authorId,
        public readonly ?int $categoryId,
        public readonly ?array $tags,
        public ?int $_authorId = null
    ) {
        $this->_authorId = Post::select('author_id')->findOrFail($this->id)->author_id;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            title: $data['title'] ?? null,
            content: $data['content'] ?? null,
            state: $data['state'] ?? null,
            authorId: $data['author_id'] ?? null,
            categoryId: $data['category_id'] ?? null,
            tags: $data['tags'] ?? null
        );
    }

    public function toArray(): array
    {
        $data = [
            'title' => $this->title,
            'content' => $this->content,
            'state' => $this->state,
            'author_id' => $this->authorId,
            'category_id' => $this->categoryId,
            'tags' => $this->tags,
        ];

        return array_filter($data, fn ($v) => ! is_null($v));
    }
}
