<?php

namespace App\Modules\Permission\Models;

use App\Modules\Shared\Constants\Operator;
use App\Modules\Shared\Traits\Filterable;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    use Filterable;

    public static array $filters = [
        'name' => Operator::Equal,
        'created_at' => Operator::Equal,
        'updated_at' => Operator::Equal,
    ];
}
