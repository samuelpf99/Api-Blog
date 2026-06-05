<?php

namespace App\Modules\Tag\Models;

use App\Modules\Post\Models\Post;
use App\Modules\Shared\Constants\Operator;
use App\Modules\Shared\Traits\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use Filterable;

    protected $table = 'tags';

    protected $fillable = ['name'];

    public static array $relationNames = ['posts'];

    public static array $filters = [
        'name' => Operator::Equal,
        'created_at' => Operator::Equal,
        'updated_at' => Operator::Equal,
    ];

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}
