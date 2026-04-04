<?php

namespace App\Modules\Tag\Requests;

use App\Modules\Tag\Dto\TagCreateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class TagCreateRequest extends BaseFormRequest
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
        return [
            'name' => $this->json('name') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'name'    => 'required|string',
        ];
    }

    public function toDto(): TagCreateDto
    {
        return new TagCreateDto(
            name: $this->validated('name'),
        );
    }
}
