<?php

namespace App\Modules\PostReaction\Requests;

use App\Modules\Post\Dtos\PostUpdateReactionDto;
use App\Modules\Post\Enums\PostReactionType;
use App\Modules\PostReaction\Dtos\PostReactionUpdateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class PostReactionUpdateRequest extends BaseFormRequest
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
            'reaction_type' => $this->json('reaction_type') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'id' => 'required|integer|exists:post_reactions,id',
            'reaction_type' => 'required|in:' . implode(',', PostReactionType::arrayNames()),
        ];
    }

    public function toDto(): PostReactionUpdateDto
    {
        return new PostReactionUpdateDto(
            id: $this->validated('id'),
            reactionType: $this->validated('reaction_type'),
        );
    }
}
