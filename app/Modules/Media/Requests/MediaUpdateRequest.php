<?php

namespace App\Modules\Media\Requests;

use App\Modules\Media\Dtos\MediaUpdateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Validator;
use phpDocumentor\Reflection\Types\This;

class MediaUpdateRequest extends BaseFormRequest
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
            'id' => $this->route('id') ?? null,
            'filename' => $this->json('filename') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'id' => 'required|integer|exists:medias,id',
            'filename' => 'required|string',
        ];
    }

    public function toDto(): MediaUpdateDto
    {

        return new MediaUpdateDto(
            id: $this->validated('id'),
            filename: $this->validated('filename')
        );
    }
}
