<?php

namespace App\Modules\Media\Dtos;

use App\Modules\Shared\Base\BaseDto;

class MediaMetadataCreateDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public ?int $_ownerId = null
    ) {}

    public static function fromArray(array $data): self
    {

        return new self(id: $data['id']);
    }

    public function toArray(): array
    {
        return ['id' => $this->id];
    }
}
