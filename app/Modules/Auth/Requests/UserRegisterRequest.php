<?php

namespace App\Modules\Auth\Requests;

use App\Modules\Auth\Dtos\UserRegisterDto;
use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\User\Enums\UserRole;
use App\Modules\User\Enums\UserState;
use Illuminate\Contracts\Validation\ValidationRule;

class UserRegisterRequest extends BaseFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
            'name'     => $this->json('name') ?? null,
            'email'    => $this->json('email') ?? null,
            'password' => $this->json('password') ?? null,
            'role' => $this->json('role') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|string|in:' . implode(',', UserRole::arrayNames())
        ];
    }

    public function toDto(): UserRegisterDto
    {
        return new UserRegisterDto(
            name: $this->validated('name'),
            email: $this->validated('email'),
            password: $this->validated('password'),
            role: $this->validated('role'),
            state: UserState::Active->value,
        );
    }
}
