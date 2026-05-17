<?php

namespace App\Modules\Role\Requests;

use App\Modules\Role\Dtos\RoleDeleteDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class RoleDeleteRequest extends BaseFormRequest
{
    /**
     * Determine if the role is authorized to make this request.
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

    public function toDto(): RoleDeleteDto
    {
        return new RoleDeleteDto(id: $this->validated('id'));
    }
}
