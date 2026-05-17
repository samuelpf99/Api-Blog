<?php

namespace App\Modules\Role\Requests;

use App\Modules\Role\Dtos\RoleCreateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\User\Enums\UserPermission;
use Illuminate\Contracts\Validation\ValidationRule;

class RoleCreateRequest extends BaseFormRequest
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
            'name' => $this->json('name') ?? null,
            'permissions' => $this->json('permissions') ?? [],
        ];
    }

    public function addToRules(): array
    {
        return [
            'name' => 'required|string|unique:roles,name',
            'permissions' => 'required|array',
            'permissions.*' => 'required|in:' . implode(',', UserPermission::arrayNames()),
        ];
    }

    public function toDto(): RoleCreateDto
    {
        return new RoleCreateDto(
            name: $this->validated('name'),
            permissions: $this->validated('permissions')
        );
    }
}
