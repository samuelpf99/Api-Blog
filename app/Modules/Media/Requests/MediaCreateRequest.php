<?php

namespace App\Modules\Media\Requests;

use App\Modules\Media\Dtos\MediaCreateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class MediaCreateRequest extends BaseFormRequest
{
    /**
     * Determine if the media is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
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
            'filename' => 'nullable|string|max:255|unique:medias,filename',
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
