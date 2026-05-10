<?php

namespace App\Modules\Media\Dtos;

use App\Modules\Shared\Base\BaseDto;
use Auth;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MediaCreateDto extends BaseDto
{
    public readonly string $filenameStored;
    public readonly string $mimetype;
    public readonly string $extension;
    public readonly int|false $size;
    public readonly string $dimension;
    public readonly int|null $ownerId;
    public string $url;

    public function __construct(
        public readonly UploadedFile $file,
        public string $filename
    ) {
        $this->extension = $file->extension();
        $original =  $filename  ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $this->filename = Str::slug($original);
        $this->filenameStored = $file->hashName();
        $this->mimetype = $file->getMimeType();
        $this->size = $file->getSize();
        $this->dimension = json_encode($file->dimensions());
        $this->ownerId = Auth::id();
        $this->url = asset('storage/uploads/' . $this->filenameStored);
    }

    public static function fromArray(array $data): self
    {
        return new self(
            file: $data['file'],
            filename: $data['filename']


        );
    }

    public function toArray(): array
    {
        return [
            'filename' => $this->filename,
            'filename_stored' => $this->filenameStored,
            'mimetype' => $this->mimetype,
            'extension' => $this->extension,
            'size' => $this->size,
            'dimension' => $this->dimension,
            'owner_id' => $this->ownerId,
            'url' => $this->url,

        ];
    }
}
