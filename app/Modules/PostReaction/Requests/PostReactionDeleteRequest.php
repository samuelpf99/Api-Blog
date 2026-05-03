<?php

namespace App\Modules\PostReaction\Requests;

use App\Modules\Post\Dtos\PostDeleteDto;
use App\Modules\PostReaction\Dtos\PostReactionDeleteDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class PostReactionDeleteRequest extends BaseFormRequest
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
        ];
    }

    public function addToRules(): array
    {
        return [
            'id' => 'required|integer|exists:post_reactions,id',
        ];
    }

    public function toDto(): PostReactionDeleteDto
    {
        return new PostReactionDeleteDto(id: $this->validated('id'));
    }
}
