<?php

namespace App\Modules\Role\Models;

use App\Modules\PostReaction\Resources\RoleResource;
use App\Modules\Shared\Constants\Operator;
use App\Modules\Shared\Traits\Filterable;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Spatie\Permission\Models\Role as SpatieRole;

#[UseResource(RoleResource::class)]
class Role extends SpatieRole
{
    use Filterable;

    public static array $filters = [
        'name' => Operator::Equal,
        'created_at' => Operator::Equal,
        'updated_at' => Operator::Equal,
    ];
}
