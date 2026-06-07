<?php

namespace App\Modules\Permission\Models;

use App\Modules\PostReaction\Resources\PermissionResource;
use App\Modules\Shared\Constants\Operator;
use App\Modules\Shared\Traits\Filterable;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Spatie\Permission\Models\Permission as SpatiePermission;

#[UseResource(PermissionResource::class)]
class Permission extends SpatiePermission
{
    use Filterable;

    public static array $filters = [
        'name' => Operator::Equal,
        'created_at' => Operator::Equal,
        'updated_at' => Operator::Equal,
    ];
}
