<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Modules\Shared\Constants\Operator;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'state',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public static array $relationNames = ['posts'];

    public static array $filters = [
        'name'              => Operator::Equal,
        'email'             => Operator::Equal,
        'email_verified_at' => Operator::Equal,
        'state'             => Operator::Equal,
        'created_at'        => Operator::Equal,
        'updated_at'        => Operator::Equal,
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

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'author_id', 'id');
    }
}
