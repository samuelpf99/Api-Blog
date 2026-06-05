<?php

namespace App\Modules\Permission\Gates;

use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Gate;

final class PermissionGates implements LoaderInterface
{
    const GET_ALL = 'permission-get-all';

    const GET = 'permission-get';

    public static function load()
    {
        Gate::define(self::GET_ALL, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::PERMISSION_READ);
        });

        Gate::define(self::GET, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::PERMISSION_READ);
        });

    }
}
