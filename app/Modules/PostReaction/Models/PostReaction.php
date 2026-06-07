<?php

namespace App\Modules\PostReaction\Models;

use App\Modules\Post\Models\Post;
use App\Modules\PostReaction\Resources\PostReactionResource;
use App\Modules\Shared\Constants\Operator;
use App\Modules\Shared\Traits\Filterable;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[UseResource(PostReactionResource::class)]
class PostReaction extends Model
{
    use Filterable;

    protected $table = 'post_reactions';

    protected $fillable = ['post_id', 'user_id', 'reaction_type'];

    public static array $relationNames = ['post', 'user'];

    public static array $filters = [
        'post_id' => Operator::Equal,
        'user_id' => Operator::Equal,
        'reaction_type' => Operator::Equal,
        'created_at' => Operator::Equal,
        'updated_at' => Operator::Equal,

    ];

    public function post(): HasOne
    {
        return $this->hasOne(Post::class, 'id', 'post_id');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }
}
