<?php

namespace App\Modules\Post\Requests;

use App\Modules\Post\Dtos\PostUpdateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Validator;
use phpDocumentor\Reflection\Types\This;

class PostUpdateRequest extends BaseFormRequest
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
            'id'          => $this->route('id') ?? null,
            'title'       => $this->input('title') ?? null,
            'content'     => $this->input('content') ?? null,
            'state'       => $this->input('state') ?? null,
            'author_id'   => $this->input('author_id') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'id'          => 'required|integer|exists:posts,id',
            'title'       => 'nullable|string',
            'content'     => 'nullable|string',
            'state'       => 'nullable|string|max:10',
            'author_id'   => 'nullable|integer|exists:users,id',
        ];
    }

    protected function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            if (
                ! $this->filled('title') &&
                ! $this->filled('content') &&
                ! $this->filled('state') &&
                ! $this->filled('author_id')
            ) {
                $validator->errors()->add('fields', 'You have to send at least: title, content, state or author_id.');
            }
        });
    }

    public function toDto(): PostUpdateDto
    {

        return new PostUpdateDto(
            id: $this->validated('id'),
            title: $this->validated('title'),
            content: $this->validated('content'),
            state: $this->validated('state'),
            authorId: $this->validated('author_id'),
        );
    }
}
