<?php

namespace App\Modules\Category\Gates;

use App\Models\User;
use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Enums\UserRole;
use Illuminate\Support\Facades\Gate;

final class CategoryGates implements LoaderInterface
{
    const GET_ALL = 'category-get-all';
    const GET = 'category-get';
    const CREATE = 'category-create';
    const UPDATE = 'category-update';
    const DELETE = 'category-delete';

    static function load()
    {
        Gate::define(self::GET_ALL, function (User $authUser) {
            return $authUser->hasRole(UserRole::Admin);
        });

        Gate::define(self::GET, function (User $authUser) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::CATEGORY_READ);
        });

        Gate::define(self::CREATE, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::CATEGORY_CREATE);
        });

        Gate::define(self::UPDATE, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::CATEGORY_UPDATE);
        });

        Gate::define(self::DELETE, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::CATEGORY_DELETE);
        });
    }
}
