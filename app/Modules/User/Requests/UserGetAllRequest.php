<?php

namespace App\Modules\User\Requests;

use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\User\Dto\UserGetAllDto;


class UserGetAllRequest extends BaseFormRequest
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
    public $withPaginationOptions = true;

    public function addToValidationData(): array
    {
        return [
            'filters' => [
                'name' => $this->query('name', null),
                'email' => $this->query('email', null),
                'email_verified_at' => $this->query('email_verified_at', null),
                'state' => $this->query('state', null),
                'created_at' => $this->query('created_at', null),
                'updated_at' => $this->query('updated_at', null),
            ]
        ];
    }
    public function addToRules(): array
    {
        return [
            'filters.name' => 'string|nullable',
            'filters.email' => 'email|nullable',
            'filters.email_verified_at' => 'date|nullable',
            'filters.state' => 'string|nullable',
            'filters.created_at' => 'date|nullable',
            'filters.updated_at' => 'date|nullable',
        ];
    }

    public function cleanNullFilters($validated)
    {
        foreach ($validated['filters'] as $name => $value) {
            if ($value !== null) {
                continue;
            }
            unset($validated['filters'][$name]);
        }
        return $validated;
    }

    public function toDto(): UserGetAllDto
    {
        return UserGetAllDto::fromRequest($this->cleanNullFilters($this->validated()));
    }
}
