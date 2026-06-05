<?php

namespace App\Modules\Category\Gates;

use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Gate;

final class CategoryGates implements LoaderInterface
{
    const GET_ALL = 'category-get-all';

    const GET = 'category-get';

    const CREATE = 'category-create';

    const UPDATE = 'category-update';

    const DELETE = 'category-delete';

    public static function load()
    {
        Gate::define(self::GET_ALL, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::CATEGORY_READ);
        });

        Gate::define(self::GET, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::CATEGORY_READ);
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
