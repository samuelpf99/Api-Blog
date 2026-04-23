<?php

namespace App\Modules\Category\Requests;

use App\Modules\Category\Dtos\CategoryCreateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class CategoryCreateRequest extends BaseFormRequest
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
            'name' => $this->json('name') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'name'    => 'required|string|unique:categories,name',
        ];
    }

    public function toDto(): CategoryCreateDto
    {
        return new CategoryCreateDto(
            name: $this->validated('name'),
        );
    }
}
