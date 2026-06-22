<?php

namespace App\Modules\Role\Gates;

use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Gate;

final class RoleGates implements LoaderInterface
{
    const GET_ALL = 'role-get-all';

    const GET = 'role-get';

    const CREATE = 'role-create';

    const UPDATE = 'role-update';

    const DELETE = 'role-delete';

    public static function load()
    {
        Gate::define(self::GET_ALL, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::ROLE_READ);
        });

        Gate::define(self::GET, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::ROLE_READ);
        });

        Gate::define(self::CREATE, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::ROLE_CREATE);
        });

        Gate::define(self::UPDATE, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::ROLE_UPDATE);
        });

        Gate::define(self::DELETE, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::ROLE_DELETE);
        });
    }
}
