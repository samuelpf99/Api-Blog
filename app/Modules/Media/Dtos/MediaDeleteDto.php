<?php

namespace App\Modules\Media\Dtos;

use App\Models\Media;
use App\Modules\Shared\Base\BaseDto;

class MediaDeleteDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public ?int $_authorId = null
    ) {
        $this->_authorId = Media::select('author_id')->findOrFail($this->id)->author_id;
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
