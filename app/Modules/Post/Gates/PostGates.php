<?php

namespace App\Modules\Post\Gates;

use App\Models\User;
use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Enums\UserRole;
use Illuminate\Support\Facades\Gate;

final class PostGates implements LoaderInterface
{
    static string $prefix = 'posts';
    static function addPrefix(string $gateName)
    {
        return self::$prefix . '-' . $gateName;
    }
    static function load()
    {
        Gate::define(self::addPrefix('get-all'), function (User $authUser) {
            return true;
        });

        Gate::define(self::addPrefix('get'), function (User $authUser, int $id) {
            return true;
            // $authUser->hasRole(UserRole::Admin) ||
            // $authUser->hasPermissionTo(UserPermission::POST_READ_ANY) ||
            // $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::POST_READ_OWN);
        });

        Gate::define(self::addPrefix('create'), function (User $authUser) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasRole(UserRole::Author) ||
                $authUser->hasPermissionTo(UserPermission::POST_CREATE);
        });

        Gate::define(self::addPrefix('update'), function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::POST_UPDATE_ANY)  ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::POST_UPDATE_OWN);
        });

        Gate::define(self::addPrefix('delete'), function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::POST_DELETE_ANY) ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::POST_DELETE_OWN);
        });
    }
}
