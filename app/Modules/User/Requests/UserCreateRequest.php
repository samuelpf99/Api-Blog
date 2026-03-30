<?php

namespace App\Modules\User\Requests;

use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\User\Dto\UserCreateDto;
use App\Modules\User\Dto\UserGetDto;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function addToValidationData(): array
    {
        return [
            'name' => $this->json('name') ?? null,
            'email' => $this->json('email') ?? null,
            'password' => $this->json('password') ?? null,
            'state' => $this->json('state') ?? null
        ];
    }
    public function addToRules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'state' => 'required|in:active,inactive'
        ];
    }

    public function toDto(): UserCreateDto
    {
        return UserCreateDto::fromRequest($this->validated());
    }
}
