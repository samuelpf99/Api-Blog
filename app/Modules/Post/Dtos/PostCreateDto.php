<?php

namespace App\Modules\Post\Dtos;

use App\Modules\Shared\Base\BaseDto;

class PostCreateDto extends BaseDto
{
    public function __construct(public readonly string $title, public readonly string $content, public readonly string $state, public readonly int $authorId) {}

    public static function fromArray(array $data): self
    {
        return new self(title: $data['title'], content: $data['content'], state: $data['state'], authorId: $data['author_id']);
    }

    public function toArray(): array
    {
        return ['title' => $this->title, 'content' => $this->content, 'state' => $this->state, 'author_id' => $this->authorId];
    }
}
