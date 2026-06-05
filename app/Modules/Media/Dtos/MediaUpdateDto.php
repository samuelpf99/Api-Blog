<?php

namespace App\Modules\Media\Dtos;

use App\Modules\Media\Models\Media;
use App\Modules\Shared\Base\BaseDto;

class MediaUpdateDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly string $filename,
        public ?int $_ownerId = null
    ) {
        $this->_ownerId = Media::select('owner_id')->findOrFail($this->id)->owner_id;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            filename: $data['filename'],
        );
    }

    public function toArray(): array
    {
        return [
            'filename' => $this->filename,
        ];
    }
}
