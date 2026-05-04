<?php

namespace App\Modules\Media\Requests;

use App\Modules\Media\Dtos\MediaCreateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class MediaCreateRequest extends BaseFormRequest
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
    public function addToValidationData(): array
    {
        return [
            'title' => $this->json('title') ?? null,
            'content' => $this->json('content') ?? null,
            'state' => $this->json('state') ?? null,
            'author_id' => $this->json('author_id') ?? null,
            'category_id' => $this->json('category_id') ?? null,
            'tags' => $this->input('tags') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'title' => 'required|string',
            'content' => 'required|string',
            'state' => 'required|string|max:10',
            'author_id' => 'required|integer|exists:users,id',
            'category_id' => 'nullable|integer|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ];
    }

    public function toDto(): MediaCreateDto
    {
        return new MediaCreateDto(
            title: $this->validated('title'),
            content: $this->validated('content'),
            state: $this->validated('state'),
            authorId: $this->validated('author_id'),
            categoryId: $this->validated('category_id'),
            tags: $this->validated('tags'),
        );
    }
}
