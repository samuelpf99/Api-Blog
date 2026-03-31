<?php

namespace App\Models;

use App\Modules\Shared\Constants\Operator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Post extends Model
{
    protected $table = 'posts';

    protected $fillable = ['title', 'content', 'state', 'author_id'];

    public static $relationNames = ['author'];

    public static array $filters = [
        'title'                 => Operator::Equal,
        'content'               => Operator::Equal,
        'state'                 => Operator::Equal,
        'author_id'             => Operator::Equal,
        'created_at'            => Operator::Equal,
        'updated_at'            => Operator::Equal,

    ];

    public function filter(Builder $query, array $filters)
    {
        if (empty($filters)) {
            return;
        } else {
            foreach ($filters as $name => $value) {
                if ($this::$filters[$name] == Operator::Like) {
                    $query->where($name, Operator::Like->value, "%$value%");
                } else {
                    $query->where($name, Operator::Equal->value, $value);
                }
            }
        }

        return $query;
    }

    public function author(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'author_id');
    }
}
