<?php

namespace App\Modules\PostReaction\Dtos;

use App\Modules\Shared\Base\BaseDto;

class PostReactionUpdateDto extends BaseDto
{
    public function __construct(public readonly int $id, public readonly string $reactionType) {}

    public static function fromArray(array $data): self
    {
        return new self(id: $data['id'], reactionType: $data['reaction_type']);
    }

    public function toArray(): array
    {
        return ['id' => $this->id, 'reaction_type' => $this->reactionType];
    }
}
