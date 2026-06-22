<?php

namespace App\Modules\User\Resources;

use App\Modules\Comment\Resources\CommentResource;
use App\Modules\Post\Resources\PostResource;
use App\Modules\Role\Resources\RoleResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'state' => $this->state,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'roles' => RoleResource::collection($this->whenLoaded('roles')),
            'posts' => PostResource::collection($this->whenLoaded('posts')),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
            'roles_count' => $this->whenCounted('roles'),
            'posts_count' => $this->whenCounted('posts'),
            'comments_count' => $this->whenCounted('comments')
        ];
    }
}
