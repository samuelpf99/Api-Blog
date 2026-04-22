<?php

namespace App\Modules\User\Gates;

use App\Models\User;
use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Enums\UserRole;
use Illuminate\Support\Facades\Gate;

class UserGates implements LoaderInterface
{

    static function load()
    {
        Gate::define('getAll', function (User $authUser) {
            return $authUser->hasRole(UserRole::Admin);
        });

        // get → cualquiera puede ver
        Gate::define('get', function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::USER_READ_ANY) ||
                $authUser->id == $id;
        });

        // create → cualquiera puede crear
        Gate::define('create', function (User $authUser) {
            return $authUser->hasRole(UserRole::Admin);
        });

        // update → cualquiera puede actualizar
        Gate::define('update', function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::USER_UPDATE_ANY)  ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::USER_UPDATE_OWN);
        });

        // delete → cualquiera puede eliminar
        Gate::define('delete', function (User $authUser, int $id) {
            return $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::USER_DELETE_ANY) ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::USER_DELETE_OWN);
        });
    }
}
