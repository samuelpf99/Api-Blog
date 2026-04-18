<?php

namespace App\Models;

use App\Modules\Shared\Constants\Operator;
use App\Modules\Shared\Traits\Filterable;
use App\Policies\TagPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[UsePolicy(TagPolicy::class)]
class Tag extends Model
{
    use Filterable;

    protected $table = 'tags';

    protected $fillable = ['name'];

    public static $relationNames = ['posts'];

    public static array $filters = [
        'name' => Operator::Equal,
    ];

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}
