<?php

namespace App\Modules\Media\Requests;

use App\Modules\Media\Dtos\MediaUpdateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Validator;
use phpDocumentor\Reflection\Types\This;

class MediaUpdateRequest extends BaseFormRequest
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
            'id' => $this->route('id') ?? null,
            'title' => $this->input('title') ?? null,
            'content' => $this->input('content') ?? null,
            'state' => $this->input('state') ?? null,
            'author_id' => $this->input('author_id') ?? null,
            'category_id' => $this->input('category_id') ?? null,
            'tags' => $this->input('tags') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'id' => 'required|integer|exists:medias,id',
            'title' => 'nullable|string',
            'content' => 'nullable|string',
            'state' => 'nullable|string|max:10',
            'author_id' => 'nullable|integer|exists:users,id',
            'category_id' => 'nullable|integer|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ];
    }

    protected function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            if (
                ! $this->filled('title') &&
                ! $this->filled('content') &&
                ! $this->filled('state') &&
                ! $this->filled('author_id') &&
                ! $this->filled('category_id') &&
                ! $this->filled('tags')

            ) {
                $validator->errors()->add('fields', 'You have to send at least: title, content, state, tags, category_id or author_id.');
            }
        });
    }

    public function toDto(): MediaUpdateDto
    {

        return new MediaUpdateDto(
            id: $this->validated('id'),
            title: $this->validated('title'),
            content: $this->validated('content'),
            state: $this->validated('state'),
            authorId: $this->validated('author_id'),
            categoryId: $this->validated('category_id'),
            tags: $this->validated('tags'),
        );
    }
}
