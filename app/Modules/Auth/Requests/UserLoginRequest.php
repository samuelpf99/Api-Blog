<?php

namespace App\Modules\Auth\Requests;

use App\Modules\Auth\Dtos\UserLoginDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class UserLoginRequest extends BaseFormRequest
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
            'email'    => $this->json('email') ?? null,
            'password' => $this->json('password') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'email'    => 'required|email',
            'password' => 'required|string|min:8',
        ];
    }

    public function toDto(): UserLoginDto
    {
        return new UserLoginDto(
            email: $this->validated('email'),
            password: $this->validated('password'),
        );
    }
}
