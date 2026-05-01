<?php

namespace App\Modules\PostReaction\Requests;

use App\Modules\Post\Dtos\PostGetAllDto;
use App\Modules\PostReaction\Dtos\PostReactionGetAllDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class PostReactionGetAllRequest extends BaseFormRequest
{
    /**
     * Determine if the post is authorized to make this request.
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
                'post_id' => $this->query('post_id', null),
                'user_id' => $this->query('user_id', null),
                'reaction_type' => $this->query('state', null),
                'created_at' => $this->query('created_at', null),
                'updated_at' => $this->query('updated_at', null),
            ],
        ];
    }

    public function addToRules(): array
    {
        return [
            'filters.post_id' => 'string|nullable',
            'filters.user_id' => 'string|nullable',
            'filters.reaction_type' => 'string|nullable',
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

    public function toDto(): PostReactionGetAllDto
    {
        return new PostReactionGetAllDto(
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
