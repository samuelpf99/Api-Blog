<?php

namespace App\Models;

use App\Modules\Shared\Constants\Operator;
use App\Modules\Shared\Traits\Filterable;
use App\Policies\PostPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[UsePolicy(PostPolicy::class)]
class Post extends Model
{
    use Filterable;

    protected $table = 'posts';

    protected $fillable = ['title', 'content', 'state', 'author_id', 'category_id'];

    public static $relationNames = ['author', 'category', 'comments'];

    public static array $filters = [
        'title'                 => Operator::Equal,
        'content'               => Operator::Equal,
        'state'                 => Operator::Equal,
        'author_id'             => Operator::Equal,
        'category_id'             => Operator::Equal,
        'created_at'            => Operator::Equal,
        'updated_at'            => Operator::Equal,

    ];

    public function author(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'author_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'post_id', 'id');
    }

    public function category(): HasOne
    {
        return $this->hasOne(Category::class, 'id', 'category_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(PostReaction::class, 'post_id', 'id');
    }
}
