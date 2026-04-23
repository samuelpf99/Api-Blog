<?php

namespace App\Modules\User\Gates;

use App\Models\User;
use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Enums\UserRole;
use Illuminate\Support\Facades\Gate;

final class UserGates implements LoaderInterface
{
    static string $prefix = 'users';
    static function addPrefix(string $gateName)
    {
        return self::$prefix . '-' . $gateName;
    }

    static function load()
    {
        Gate::define(self::addPrefix('get-all'), function (User $authUser) {
            return $authUser->hasRole(UserRole::Reader);
        });

        Gate::define(self::addPrefix('get'), function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::USER_READ_ANY) ||
                $authUser->id == $id;
        });

        Gate::define(self::addPrefix('create'), function (User $authUser) {
            return $authUser->hasRole(UserRole::Admin);
        });

        Gate::define(self::addPrefix('update'), function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::USER_UPDATE_ANY)  ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::USER_UPDATE_OWN);
        });

        Gate::define(self::addPrefix('delete'), function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::USER_DELETE_ANY) ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::USER_DELETE_OWN);
        });
    }
}
