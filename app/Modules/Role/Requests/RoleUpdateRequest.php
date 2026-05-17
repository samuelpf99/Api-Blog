<?php

namespace App\Modules\Role\Requests;

use App\Modules\Role\Dtos\RoleUpdateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\User\Enums\UserPermission;
use Illuminate\Contracts\Validation\ValidationRule;

class RoleUpdateRequest extends BaseFormRequest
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
            'permissions' => $this->input('permissions') ?? [],
        ];
    }

    public function addToRules(): array
    {
        return [
            'id' => 'required|integer|exists:roles,id',
            'permissions' => 'required|array',
            'permissions.*' => 'required|in:' . implode(',', UserPermission::arrayNames()),

        ];
    }

    public function toDto(): RoleUpdateDto
    {

        return new RoleUpdateDto(
            id: $this->validated('id'),
            permissions: $this->validated('permissions'),
        );
    }
}
