<?php

namespace App\Modules\Tag\Requests;

use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\Tag\Dtos\TagGetDto;
use Illuminate\Contracts\Validation\ValidationRule;

class TagGetRequest extends BaseFormRequest
{
    /**
     * Determine if the tag is authorized to make this request.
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
        return ['id' => 'required|integer|exists:tags,id'];
    }

    public function toDto(): TagGetDto
    {
        return new TagGetDto(
            id: $this->validated('id'),
            with: $this->validated('with'),
            counts: $this->validated('counts'),
        );
    }

    public function messages()
    {
        return ['id' => 'Tag not found'];
    }
}
