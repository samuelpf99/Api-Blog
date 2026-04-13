<?php

namespace App\Modules\Category\Requests;

use App\Modules\Category\Dtos\CategoryGetAllDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class CategoryGetAllRequest extends BaseFormRequest
{
    /**
     * Determine if the category is authorized to make this request.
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
                'name'                  => $this->query('name', null),
                'created_at'            => $this->query('created_at', null),
                'updated_at'            => $this->query('updated_at', null),
            ],
        ];
    }

    public function addToRules(): array
    {
        return [
            'filters.name'          => 'nullable|string',
            'filters.created_at'    => 'date|nullable',
            'filters.updated_at'    => 'date|nullable',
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

    public function toDto(): CategoryGetAllDto
    {
        return new CategoryGetAllDto(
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
