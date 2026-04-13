<?php

namespace App\Modules\Post\Requests;

use App\Modules\Post\Dto\PostCreateDto;
use App\Modules\Post\Dtos\PostCreateReactionDto;
use App\Modules\Post\Dtos\PostUpdateReactionDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class PostUpdateReactionRequest extends BaseFormRequest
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
            'reaction_type'   => $this->json('reaction_type') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'id' => 'required|integer|exists:post_reactions,id',
            'reaction_type'  => 'required|string',
        ];
    }

    public function toDto(): PostUpdateReactionDto
    {
        return new PostUpdateReactionDto(
            id:$this->validated('id'),
            reactionType: $this->validated('reaction_type'),
        );
    }
}
