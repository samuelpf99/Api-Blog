<?php

namespace App\Modules\User\Models;

use App\Modules\Comment\Models\Comment;
use App\Modules\Post\Models\Post;
use App\Modules\Shared\Constants\Operator;
use App\Modules\Shared\Traits\Filterable;
use App\Modules\User\Resources\UserResource;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[UseFactory(UserFactory::class)]
#[UseResource(UserResource::class)]
class User extends Authenticatable
{
    use Filterable, HasApiTokens, HasFactory, HasRoles, Notifiable;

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

    public static array $relationNames = ['roles','posts', 'comments'];

    public static array $filters = [
        'name' => Operator::Equal,
        'email' => Operator::Equal,
        'email_verified_at' => Operator::Equal,
        'state' => Operator::Equal,
        'created_at' => Operator::Equal,
        'updated_at' => Operator::Equal,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'author_id', 'id');
    }

    public function comments(): HasMany
    {

        return $this->hasMany(Comment::class, 'author_id', 'id');
    }
}
