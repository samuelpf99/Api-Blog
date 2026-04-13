<?php

namespace App\Modules\User\Requests;

use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\User\Dtos\UserGetDto;
use Illuminate\Contracts\Validation\ValidationRule;

class UserGetRequest extends BaseFormRequest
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
        return ['id' => $this->route('id') ?? null];
    }

    public function addToRules(): array
    {
        return ['id' => 'required|integer|exists:users,id'];
    }

    public function toDto(): UserGetDto
    {
        return new UserGetDto(
            id: $this->validated('id'),
            with: $this->validated('with'),
            counts: $this->validated('counts'),
        );
    }

    public function messages()
    {
        return ['id' => 'User not found'];
    }
}
