<?php

namespace App\Modules\Post\Requests;

use App\Modules\Post\Dtos\PostCreateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class PostCreateRequest extends BaseFormRequest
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
            'title' => $this->json('title') ?? null,
            'slug' => $this->json('slug') ?? null,
            'content' => $this->json('content') ?? null,
            'state' => $this->json('state') ?? null,
            'author_id' => $this->json('author_id') ?? null,
            'category_id' => $this->json('category_id') ?? null,
            'tags' => $this->input('tags') ?? [],
        ];
    }

    public function addToRules(): array
    {
        return [
            'title' => 'required|string',
            'slug' => 'required|string',
            'content' => 'required|string',
            'state' => 'required|string|max:10',
            'author_id' => 'required|integer|exists:users,id',
            'category_id' => 'nullable|integer|exists:categories,id',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id',
        ];
    }

    public function toDto(): PostCreateDto
    {
        return new PostCreateDto(
            title: $this->validated('title'),
            slug: $this->validated('slug'),
            content: $this->validated('content'),
            state: $this->validated('state'),
            authorId: $this->validated('author_id'),
            categoryId: $this->validated('category_id'),
            tags: $this->validated('tags'),
        );
    }
}
