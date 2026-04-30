<?php

namespace App\Models;

use App\Modules\Shared\Constants\Operator;
use App\Modules\Shared\Traits\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $post_id
 * @property int $user_id
 * @property string $reaction_type
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostReaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostReaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostReaction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostReaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostReaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostReaction wherePostId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostReaction whereReactionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostReaction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostReaction whereUserId($value)
 *
 * @mixin \Eloquent
 * @mixin IdeHelperPostReaction
 */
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
