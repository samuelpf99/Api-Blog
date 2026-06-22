<?php

namespace App\Modules\Post\Models;

use App\Modules\Category\Models\Category;
use App\Modules\Comment\Models\Comment;
use App\Modules\Post\Resources\PostResource;
use App\Modules\PostReaction\Models\PostReaction;
use App\Modules\Shared\Constants\Operator;
use App\Modules\Shared\Traits\Filterable;
use App\Modules\Tag\Models\Tag;
use App\Modules\User\Models\User;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[UseResource(PostResource::class)]
class Post extends Model
{
    use Filterable;

    protected $table = 'posts';

    protected $fillable = ['title', 'slug', 'content', 'state', 'author_id', 'category_id'];

    public static array $relationNames = ['author', 'category', 'comments', 'tags', 'reactions'];

    public static array $filters = [
        'title' => Operator::Equal,
        'slug' => Operator::Equal,
        'content' => Operator::Equal,
        'state' => Operator::Equal,
        'author_id' => Operator::Equal,
        'category_id' => Operator::Equal,
        'created_at' => Operator::Equal,
        'updated_at' => Operator::Equal,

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
