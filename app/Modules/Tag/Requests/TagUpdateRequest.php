<?php

namespace App\Modules\Tag\Requests;

use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\Tag\Dtos\TagUpdateDto;
use Illuminate\Contracts\Validation\ValidationRule;

class TagUpdateRequest extends BaseFormRequest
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
            'id'          => $this->route('id') ?? null,
            'name'        => $this->input('name') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'id'         => 'required|integer|exists:tags,id',
            'name'       => 'string',

        ];
    }

    public function toDto(): TagUpdateDto
    {

        return new TagUpdateDto(
            id: $this->validated('id'),
            name: $this->validated('name'),
        );
    }
}
