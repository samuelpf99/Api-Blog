<?php

namespace App\Modules\Comment\Requests;

use App\Modules\Comment\Dtos\CommentGetDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class CommentGetRequest extends BaseFormRequest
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
        return ['id' => $this->route('id') ?? null];
    }

    public function addToRules(): array
    {
        return ['id' => 'required|integer|exists:comments,id'];
    }

    public function toDto(): CommentGetDto
    {
        return new CommentGetDto(
            id: $this->validated('id'),
            with: $this->validated('with'),
            counts: $this->validated('counts'),
        );
    }

    public function messages()
    {
        return ['id' => 'Comment not found'];
    }
}
