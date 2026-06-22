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
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
            'author' => new UserResource($this->whenLoaded('author')),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            'reactions' => PostReactionResource::collection($this->whenLoaded('reactions')),
            'comments_count' => $this->whenCounted('comments'),
            'author_count' => $this->whenCounted('author'),
            'category_count' => $this->whenCounted('category'),
            'tags_count' => $this->whenCounted('tags'),
            'reactions_count' => $this->whenCounted('reactions'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
