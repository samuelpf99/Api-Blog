<?php

namespace App\Modules\Comment\Dtos;

use App\Models\Comment;
use App\Modules\Shared\Base\BaseDto;

class CommentGetDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly array $with,
        public readonly array $counts,
        public readonly int $authorId,
        public readonly int $postId
    ) {}

    public static function fromArray(array $data): self
    {
        // Resolvemos el autor y el post asociados al comentario
        $comment = Comment::select(['author_id', 'post_id'])->findOrFail($data['id']);

        return new self(
            id: $data['id'],
            with: $data['with'] ?? [],
            counts: $data['counts'] ?? [],
            authorId: $comment->author_id,
            postId: $comment->post_id
        );
    }

    public function toArray(): array
    {
        return [
            'id'       => $this->id,
            'with'     => $this->with,
            'counts'   => $this->counts,
            'authorId' => $this->authorId,
            'postId'   => $this->postId,
        ];
    }
}
