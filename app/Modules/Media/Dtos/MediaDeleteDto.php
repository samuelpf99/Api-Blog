<?php

namespace App\Modules\Media\Dtos;

use App\Modules\Media\Models\Media;
use App\Modules\Shared\Base\BaseDto;

class MediaDeleteDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public ?int $_ownerId = null
    ) {
        $this->_ownerId = Media::select('owner_id')->findOrFail($this->id)->owner_id;
    }

    public static function fromArray(array $data): self
    {

        return new self(id: $data['id']);
    }

    public function toArray(): array
    {
        return ['id' => $this->id];
    }
}
