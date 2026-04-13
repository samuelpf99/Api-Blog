<?php

namespace App\Modules\Comment\Requests;

use App\Modules\Comment\Dtos\CommentUpdateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Validator;

class CommentUpdateRequest extends BaseFormRequest
{
    /**
     * Determine if the comment is authorized to make this request.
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
            'id'          => 'required|integer|exists:comments,id',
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
                ! $this->filled('content') &&
                ! $this->filled('author_id') &&
                ! $this->filled('post_id')
            ) {
                $validator->errors()->add('fields', 'You have to send at least: content, author_id, o post_id.');
            }
        });
    }

    public function toDto(): CommentUpdateDto
    {

        return new CommentUpdateDto(
            id: $this->validated('id'),
            content: $this->validated('content'),
            authorId: $this->validated('author_id'),
            postId: $this->validated('post_id'),
        );
    }
}
