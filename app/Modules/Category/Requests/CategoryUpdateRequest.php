<?php

namespace App\Modules\Category\Requests;

use App\Modules\Category\Dtos\CategoryUpdateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class CategoryUpdateRequest extends BaseFormRequest
{
    /**
     * Determine if the category is authorized to make this request.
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
            'id'         => 'required|integer|exists:categories,id',
            'name'       => 'string',

        ];
    }

    public function toDto(): CategoryUpdateDto
    {

        return new CategoryUpdateDto(
            id: $this->validated('id'),
            name: $this->validated('name'),
        );
    }
}
