<?php

namespace App\Modules\Tag\Gates;

use App\Models\User;
use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Enums\UserRole;
use Illuminate\Support\Facades\Gate;


final class TagGates implements LoaderInterface
{
    const GET_ALL = 'tag-get-all';
    const GET = 'tag-get';
    const CREATE = 'tag-create';
    const UPDATE = 'tag-update';
    const DELETE = 'tag-delete';

    static function load()
    {
        Gate::define(self::GET_ALL, function (User $authUser) {
            return $authUser->hasRole(UserRole::Admin);
        });

        Gate::define(self::GET, function (User $authUser) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::TAG_READ);
        });

        Gate::define(self::CREATE, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::TAG_CREATE);
        });

        Gate::define(self::UPDATE, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::TAG_UPDATE);
        });

        Gate::define(self::DELETE, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::TAG_DELETE);
        });
    }
}
