<?php

namespace App\Modules\Comment\Dtos;

use App\Modules\Comment\Models\Comment;
use App\Modules\Shared\Base\BaseDto;

class CommentGetDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly array $with,
        public readonly array $counts,
        public ?int $_authorId = null,
        public ?int $_postId = null
    ) {
        $comment = Comment::select(['author_id', 'post_id'])->findOrFail($id)->author_id;
        $this->_authorId = $comment->author;
        $this->_postId = $comment->post_id;
    }

    public static function fromArray(array $data): self
    {

        return new self(
            id: $data['id'],
            with: $data['with'] ?? [],
            counts: $data['counts'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'with' => $this->with,
            'counts' => $this->counts,
        ];
    }
}
