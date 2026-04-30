<?php

namespace App\Modules\PostReaction\Dtos;

use App\Modules\Shared\Base\BaseDto;

class PostReactionCreateDto extends BaseDto
{
    public function __construct(public readonly int $postId, public readonly int $userId, public readonly string $reactionType) {}

    public static function fromArray(array $data): self
    {
        return new self(postId: $data['post_id'], userId: $data['user_id'], reactionType: $data['reaction_type']);
    }

    public function toArray(): array
    {
        return ['post_id' => $this->postId, 'user_id' => $this->userId, 'reaction_type' => $this->reactionType];
    }
}
