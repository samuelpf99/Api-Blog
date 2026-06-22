<?php

namespace App\Modules\Comment\Resources;

use App\Modules\Post\Resources\PostResource;
use App\Modules\User\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'content' => $this->content,
            'author_id' => $this->author_id,
            'post_id' => $this->post_id,
            'post' => new PostResource($this->whenLoaded('post')),
            'author' => new UserResource($this->whenLoaded('author')),
            'post_count' => $this->whenCounted('post'),
            'author_count' => $this->whenCounted('author'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
