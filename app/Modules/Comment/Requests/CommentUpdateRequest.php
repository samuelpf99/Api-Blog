<?php

namespace App\Modules\Comment\Requests;

use App\Modules\Comment\Dtos\CommentUpdateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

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
            'id' => $this->route('id') ?? null,
            'content' => $this->input('content') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'id' => 'required|integer|exists:comments,id',
            'content' => 'required|string|min:2',
        ];
    }



    public function toDto(): CommentUpdateDto
    {

        return new CommentUpdateDto(
            id: $this->validated('id'),
            content: $this->validated('content'),
        );
    }
}
