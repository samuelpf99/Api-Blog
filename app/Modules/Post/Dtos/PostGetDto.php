<?php

namespace App\Modules\Post\Dtos;

use App\Models\Post;
use App\Modules\Shared\Base\BaseDto;
use Error;
use Illuminate\Support\Facades\Log;

class PostGetDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly array $with,
        public readonly array $counts,
        public ?int $_authorId = null
    ) {
        $this->_authorId = Post::select('author_id')->findOrFail($this->id)->author_id;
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
