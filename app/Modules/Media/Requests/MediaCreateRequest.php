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
            'filename' => $this->json('filename') ?? null,
            'path' => $this->json('path') ?? null,
            'mimetype' => $this->json('mimetype') ?? null,
            'size' => $this->json('size') ?? null,
            'owner_id' => $this->json('owner_id') ?? null,

        ];
    }

    public function addToRules(): array
    {
        return [
            'filename' => 'required|string',
            'path' => 'required|string',
            'mimetype' => 'required|string',
            'size' => 'required|string',
            'owner_id' => 'required|integer|exists:users,id',
        ];
    }

    public function toDto(): MediaCreateDto
    {
        return new MediaCreateDto(
            filename: $this->validated('filename'),
            path: $this->validated('path'),
            mimetype: $this->validated('mimetype'),
            size: $this->validated('size'),
            ownerId: $this->validated('owner_id'),
        );
    }
}
