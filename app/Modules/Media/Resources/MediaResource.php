<?php

namespace App\Modules\Media\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'filename' => $this->filename,
            // 'filename_stored' => $this->filename_stored,
            'url' => $this->url,
            // 'mimetype' => $this->mimetype,
            'extension' => $this->extension,
            // 'size' => $this->size,
            // 'dimension' => $this->dimension,
            'owner_id' => $this->owner_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
