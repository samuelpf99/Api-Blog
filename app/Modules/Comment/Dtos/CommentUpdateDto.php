<?php

namespace App\Modules\Comment\Dtos;

use App\Modules\Comment\Models\Comment;
use App\Modules\Shared\Base\BaseDto;

class CommentUpdateDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly string $content,
        public ?int $_authorId = null
    ) {
        $this->_authorId = Comment::select('author_id')
            ->findOrFail($this->id)->author_id;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            content: $data['content'] ?? null,
        );
    }

    public function toArray(): array
    {
        $data = [
            'content' => $this->content,
        ];

        return array_filter($data, fn ($v) => ! is_null($v));
    }
}
