<?php

namespace App\Modules\User\Gates;

use App\Models\User;
use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Enums\UserRole;
use Illuminate\Support\Facades\Gate;

final class UserGates implements LoaderInterface
{
    const GET_ALL = 'user-get-all';
    const GET = 'user-get';
    const CREATE = 'user-create';
    const UPDATE = 'user-update';
    const DELETE = 'user-delete';

    static function load()
    {
        Gate::define(self::GET_ALL, function (User $authUser) {
            return $authUser->hasRole(UserRole::Admin);
        });

        Gate::define(self::GET, function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::USER_READ_ANY) ||
                $authUser->id == $id;
        });

        Gate::define(self::CREATE, function (User $authUser) {
            return $authUser->hasRole(UserRole::Admin);
        });

        Gate::define(self::UPDATE, function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::USER_UPDATE_ANY)  ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::USER_UPDATE_OWN);
        });

        Gate::define(self::DELETE, function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::USER_DELETE_ANY) ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::USER_DELETE_OWN);
        });
    }
}
