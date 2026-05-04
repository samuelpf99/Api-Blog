<?php

namespace App\Modules\Media\Requests;

use App\Modules\Media\Dtos\MediaGetAllDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class MediaGetAllRequest extends BaseFormRequest
{
    /**
     * Determine if the media is authorized to make this request.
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
                'filename' => $this->query('filename', null),
                'path' => $this->query('path', null),
                'mimetype' => $this->query('mimetype', null),
                'size' => $this->query('size', null),
                'owner_id' => $this->query('owner_id', null),
                'created_at' => $this->query('created_at', null),
                'updated_at' => $this->query('updated_at', null),
            ],
        ];
    }

    public function addToRules(): array
    {
        return [
            'filters.filename' => 'string|nullable',
            'filters.path' => 'string|nullable',
            'filters.mimetype' => 'string|nullable',
            'filters.size' => 'string|nullable',
            'filters.owner_id' => 'integer|nullable',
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

    public function toDto(): MediaGetAllDto
    {
        return new MediaGetAllDto(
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
