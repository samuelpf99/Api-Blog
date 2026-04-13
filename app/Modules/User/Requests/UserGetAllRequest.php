<?php

namespace App\Modules\User\Requests;

use App\Modules\Shared\Base\BaseFormRequest;
use App\Modules\User\Dtos\UserGetAllDto;
use Illuminate\Contracts\Validation\ValidationRule;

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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public $withPaginationOptions = true;

    public function addToValidationData(): array
    {
        return [
            'filters' => [
                'name'              => $this->query('name', null),
                'email'             => $this->query('email', null),
                'email_verified_at' => $this->query('email_verified_at', null),
                'state'             => $this->query('state', null),
                'created_at'        => $this->query('created_at', null),
                'updated_at'        => $this->query('updated_at', null),
            ],
        ];
    }

    public function addToRules(): array
    {
        return [
            'filters.name'              => 'string|nullable',
            'filters.email'             => 'email|nullable',
            'filters.email_verified_at' => 'date|nullable',
            'filters.state'             => 'string|nullable',
            'filters.created_at'        => 'date|nullable',
            'filters.updated_at'        => 'date|nullable',
        ];
    }

    public function cleanNullFilters($filters)
    {
        foreach ($filters as $name => $value) {
            if ($value !== null) {
                continue;
            }
            unset($filters[$name]);
        }

        return $filters;
    }

    public function toDto(): UserGetAllDto
    {
        return new UserGetAllDto(
            with: $this->validated('with'),
            counts: $this->validated('counts'),
            limit: $this->validated('limit'),
            offset: $this->validated('offset'),
            orderby: $this->validated('orderby'),
            direction: $this->validated('direction'),
            filters: $this->cleanNullFilters($this->validated('filters')),
        );
    }
}
