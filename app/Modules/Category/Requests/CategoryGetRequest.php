<?php

namespace App\Modules\Category\Requests;

use App\Modules\Category\Dtos\CategoryGetDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class CategoryGetRequest extends BaseFormRequest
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
        return ['id' => $this->route('id') ?? null];
    }

    public function addToRules(): array
    {
        return ['id' => 'required|integer|exists:categories,id'];
    }

    public function toDto(): CategoryGetDto
    {
        return new CategoryGetDto(
            id: $this->validated('id'),
            with: $this->validated('with'),
            counts: $this->validated('counts'),
        );
    }

    public function messages()
    {
        return ['id' => 'Category not found'];
    }
}
