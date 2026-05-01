<?php

namespace App\Modules\PostReaction\Requests;

use App\Modules\Post\Dtos\PostCreateReactionDto;
use App\Modules\Post\Enums\PostReactionType;
use App\Modules\PostReaction\Dtos\PostReactionCreateDto;
use App\Modules\Shared\Base\BaseFormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class PostReactionCreateRequest extends BaseFormRequest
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
            'post_id' => $this->json('post_id') ?? null,
            'user_id' => $this->json('user_id') ?? null,
            'reaction_type' => $this->json('reaction_type') ?? null,
        ];
    }

    public function addToRules(): array
    {
        return [
            'post_id' => 'required|integer|exists:posts,id',
            'user_id' => 'required|integer|exists:users,id',
            'reaction_type' => 'required|in:'.implode(',', PostReactionType::arrayNames()),
        ];
    }

    public function toDto(): PostReactionCreateDto
    {
        return new PostReactionCreateDto(
            postId: $this->validated('post_id'),
            userId: $this->validated('user_id'),
            reactionType: $this->validated('reaction_type'),
        );
    }
}
