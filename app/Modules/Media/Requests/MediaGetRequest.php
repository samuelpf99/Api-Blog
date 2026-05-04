<?php

namespace App\Modules\Media\Requests;

use App\Modules\Media\Dtos\MediaGetDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class MediaGetRequest extends BaseFormRequest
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
        return ['id' => $this->route('id') ?? null];
    }

    public function addToRules(): array
    {
        return ['id' => 'required|integer|exists:medias,id'];
    }

    public function toDto(): MediaGetDto
    {
        return new MediaGetDto(
            id: $this->validated('id'),
            with: $this->validated('with'),
            counts: $this->validated('counts'),
        );
    }

    public function messages()
    {
        return ['id' => 'Media not found'];
    }
}
