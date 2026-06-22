<?php

namespace App\Modules\PostReaction\Resources;

use App\Modules\Post\Resources\PostResource;
use App\Modules\User\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostReactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'post_id' => $this->post_id,
            'user_id' => $this->user_id,
            'post' => PostResource::collection($this->whenLoaded('post')),
            'user' => UserResource::collection($this->whenLoaded('user')),
            'post_count' => $this->whenCounted('post'),
            'user_count' => $this->whenCounted('user'),
            'reaction_type' => $this->reaction_type,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
