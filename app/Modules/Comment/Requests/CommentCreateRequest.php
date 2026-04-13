<?php

namespace App\Modules\Comment\Requests;

use App\Modules\Comment\Dtos\CommentCreateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class CommentCreateRequest extends BaseFormRequest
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
            'content'        => $this->json('content') ?? null,
            'author_id'      => $this->json('author_id') ?? null,
            'post_id'        => $this->json('post_id') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'content'      => 'required|string',
            'author_id'    => 'required|integer|exists:users,id',
            'post_id'      => 'required|integer|exists:posts,id',
        ];
    }

    public function toDto(): CommentCreateDto
    {
        return new CommentCreateDto(
            content: $this->validated('content'),
            authorId: $this->validated('author_id'),
            postId: $this->validated('post_id'),
        );
    }
}
