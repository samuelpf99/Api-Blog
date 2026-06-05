<?php

namespace App\Modules\Media\Dtos;

use App\Modules\Media\Models\Media;
use App\Modules\Shared\Base\BaseDto;

class MediaGetDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly array $with,
        public readonly array $counts,
        public ?int $_ownerId = null
    ) {
        $this->_ownerId = Media::select('owner_id')->findOrFail($this->id)->author_id;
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
