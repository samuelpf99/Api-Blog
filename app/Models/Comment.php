<?php

namespace App\Models;

use App\Modules\Shared\Constants\Operator;
use App\Modules\Shared\Traits\Filterable;
use App\Policies\CommentPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[UsePolicy(CommentPolicy::class)]
class Comment extends Model
{
    use Filterable;

    protected $table = 'comments';

    protected $fillable = ['content', 'author_id', 'post_id'];

    public static $relationNames = ['author', 'post'];

    public static array $filters = [
        'content'                 => Operator::Equal,
        'author_id'               => Operator::Equal,
        'post_id'                 => Operator::Equal,
        'created_at'              => Operator::Equal,
        'updated_at'              => Operator::Equal,

    ];

    public function author(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'author_id');
    }

    public function post(): HasOne
    {
        return $this->hasOne(Post::class, 'id', 'post_id');
    }
}
