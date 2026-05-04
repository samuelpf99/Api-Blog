<?php

namespace App\Modules\Media\Dtos;

use App\Models\Media;
use App\Modules\Shared\Base\BaseDto;

class MediaUpdateDto extends BaseDto
{
    public function __construct(
        public readonly int $id,
        public readonly ?string $filename = null,
        public readonly ?string $path = null,
        public readonly ?string $mimetype = null,
        public readonly ?string $size = null,
        public ?int $_ownerId = null,
    ) {
        $this->_ownerId = Media::select('owner_id')->findOrFail($this->id)->owner_id;
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            filename: $data['filename'] ?? null,
            path: $data['path'] ?? null,
            mimetype: $data['mimetype'] ?? null,
            size: $data['size'] ?? null,
        );
    }

    public function toArray(): array
    {
        $data = [
            'filename' => $this->filename,
            'path' => $this->path,
            'mimetype' => $this->mimetype,
            'size' => $this->size,
        ];

        return array_filter($data, fn($v) => ! is_null($v));
    }
}
