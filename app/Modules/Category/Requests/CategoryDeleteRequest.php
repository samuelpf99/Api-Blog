<?php

namespace App\Modules\Category\Requests;

use App\Modules\Category\Dtos\CategoryDeleteDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class CategoryDeleteRequest extends BaseFormRequest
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
            'id' => $this->route('id') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'id' => 'required|integer|exists:categories,id',
        ];
    }

    public function toDto(): CategoryDeleteDto
    {
        return new CategoryDeleteDto(id: $this->validated('id'));
    }
}
