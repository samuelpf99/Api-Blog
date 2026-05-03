<?php

namespace App\Modules\Post\Requests;

use App\Modules\Post\Dtos\PostTagsDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class PostGetRequest extends BaseFormRequest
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
    public function addToValidationData(): array
    {
        return [
            'id' => $this->route('id') ?? null,
            'tags' => $this->json('tags') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'id' => 'required|integer|exists:posts,id',
            'tags' => 'required|array',
            'tags.*' => 'exists:tags,id',
        ];
    }

    public function toDto(): PostTagsDto
    {
        return new PostTagsDto(
            id: $this->validated('id'),
            tags: $this->validated('tags')

        );
    }

    public function messages()
    {
        return ['id' => 'Tag not found'];
    }
}
