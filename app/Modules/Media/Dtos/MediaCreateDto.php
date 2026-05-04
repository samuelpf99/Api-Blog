<?php

namespace App\Modules\Media\Dtos;

use App\Modules\Shared\Base\BaseDto;

class MediaCreateDto extends BaseDto
{
    public function __construct(
        public readonly string $filename,
        public readonly string $path,
        public readonly string $mimetype,
        public readonly string $size,
        public readonly int $ownerId,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            filename: $data['filename'],
            path: $data['path'],
            mimetype: $data['mimetype'],
            size: $data['size'],
            ownerId: $data['owner_id'],

        );
    }

    public function toArray(): array
    {
        return [
            'filename' => $this->filename,
            'path' => $this->path,
            'mimetype' => $this->mimetype,
            'size' => $this->size,
            'owner_id' => $this->ownerId,

        ];
    }
}
