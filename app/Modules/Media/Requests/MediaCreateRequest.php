<?php

namespace App\Modules\Media\Requests;

use App\Modules\Media\Dtos\MediaCreateDto;
use App\Modules\Media\Rules\UniqueNameMedia;
use App\Modules\Shared\Base\BaseFormRequest;

class MediaCreateRequest extends BaseFormRequest
{
    /**
     * Determine if the media is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function addToValidationData(): array
    {
        return [

            'file' => $this->file('file') ?? null,
            'filename' => $this->input('filename') ?? null,

        ];
    }

    public function addToRules(): array
    {
        return [
            'file' => 'required|file|mimes:jpg,png,pdf|max:2048',
            'filename' => ['nullable', 'string', 'max:255', new UniqueNameMedia],
        ];
    }

    public function toDto(): MediaCreateDto
    {
        return new MediaCreateDto(
            file: $this->validated('file'),
            filename: $this->validated('filename')
        );
    }
}
