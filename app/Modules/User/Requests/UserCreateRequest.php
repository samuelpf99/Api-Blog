<?php

namespace App\Modules\User\Requests;

use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\User\Dtos\UserCreateDto;
use App\Modules\User\Enums\UserState;
use Illuminate\Contracts\Validation\ValidationRule;

class UserCreateRequest extends BaseFormRequest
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
            'state'    => $this->json('state') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'state'    => 'required|in:' . implode(',', UserState::arrayNames()),
        ];
    }

    public function toDto(): UserCreateDto
    {
        return new UserCreateDto(
            name: $this->validated('name'),
            email: $this->validated('email'),
            password: $this->validated('password'),
            state: $this->validated('state'),
        );
    }
}
