<?php

namespace App\Modules\Post\Gates;

use App\Models\User;
use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Enums\UserRole;
use Illuminate\Support\Facades\Gate;

final class PostGates implements LoaderInterface
{
    const GET_ALL = 'post-get-all';
    const GET = 'post-get';
    const CREATE = 'post-create';
    const UPDATE = 'post-update';
    const DELETE = 'post-delete';

    static function load()
    {
        Gate::define(self::GET_ALL, function (User $authUser) {
            return true;
        });

        Gate::define(self::GET, function (User $authUser, int $id) {
            return true;
            // $authUser->hasRole(UserRole::Admin) ||
            // $authUser->hasPermissionTo(UserPermission::POST_READ_ANY) ||
            // $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::POST_READ_OWN);
        });

        Gate::define(self::CREATE, function (User $authUser) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasRole(UserRole::Author) ||
                $authUser->hasPermissionTo(UserPermission::POST_CREATE);
        });

        Gate::define(self::UPDATE, function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::POST_UPDATE_ANY)  ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::POST_UPDATE_OWN);
        });

        Gate::define(self::DELETE, function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::POST_DELETE_ANY) ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::POST_DELETE_OWN);
        });
    }
}
