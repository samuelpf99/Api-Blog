<?php

namespace App\Modules\Permission\Requests;

use App\Modules\Permission\Dtos\PermissionGetAllDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class PermissionGetAllRequest extends BaseFormRequest
{
    /**
     * Determine if the permission is authorized to make this request.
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
    public bool $withPaginationOptions = true;

    public function addToValidationData(): array
    {
        return [
            'filters' => [
                'name' => $this->query('name', null),
                'created_at' => $this->query('created_at', null),
                'updated_at' => $this->query('updated_at', null),
            ],
        ];
    }

    public function addToRules(): array
    {
        return [
            'filters.name' => 'string|nullable',
            'filters.created_at' => 'date|nullable',
            'filters.updated_at' => 'date|nullable',
        ];
    }

    public function cleanNullFilters(array $filters)
    {
        foreach ($filters as $name => $value) {
            if ($value !== null) {
                continue;
            }
            unset($filters[$name]);
        }

        return $filters;
    }

    public function toDto(): PermissionGetAllDto
    {
        return new PermissionGetAllDto(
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
