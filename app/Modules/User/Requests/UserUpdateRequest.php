<?php

namespace App\Modules\User\Requests;

use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\User\Dtos\UserUpdateDto;
use App\Modules\User\Enums\UserState;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Validator;

class UserUpdateRequest extends BaseFormRequest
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
            'id'       => $this->route('id') ?? null,
            'name'     => $this->input('name') ?? null,
            'email'    => $this->input('email') ?? null,
            'password' => $this->input('password') ?? null,
            'state'    => $this->input('state') ?? null,
        ];
    }

    public function addToRules(): array
    {

        return [
            'id'       => 'required|integer|exists:users,id',
            'name'     => 'nullable|string|max:255',
            'email'    => 'nullable|email|unique:users,email,' . $this->route('id'),
            'password' => 'nullable|string|min:8',
            'state'    => 'nullable|in:' . implode(',', UserState::arrayNames()),
        ];
    }

    protected function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            if (
                ! $this->filled('name') &&
                ! $this->filled('email') &&
                ! $this->filled('password') &&
                ! $this->filled('state')
            ) {
                $validator->errors()->add('fields', 'You have to send at least: name, email, password o state.');
            }
        });
    }

    public function toDto(): UserUpdateDto
    {

        return new UserUpdateDto(
            id: $this->validated('id'),
            name: $this->validated('name'),
            email: $this->validated('email'),
            password: $this->validated('password'),
            state: $this->validated('state'),
        );
    }
}
