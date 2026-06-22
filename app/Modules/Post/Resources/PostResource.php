<?php

namespace App\Modules\Post\Resources;

use App\Modules\Category\Resources\CategoryResource;
use App\Modules\Comment\Resources\CommentResource;
use App\Modules\PostReaction\Resources\PostReactionResource;
use App\Modules\Tag\Resources\TagResource;
use App\Modules\User\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'content' => $this->content,
            'state' => $this->state,
            'author_id' => $this->author_id,
            'category_id' => $this->category_id,
            'comments' => CommentResource::collection($this->comments),
            'author' => new UserResource($this->author),
            'category' => new CategoryResource($this->category),
            'tags' => TagResource::collection($this->tags),
            'reactions' => PostReactionResource::collection($this->reactions),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
