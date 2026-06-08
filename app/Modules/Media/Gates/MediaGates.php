<?php

namespace App\Modules\Media\Gates;

use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Gate;

final class MediaGates implements LoaderInterface
{
    const GET_ALL = 'medias-get-all';

    const GET = 'medias-get';

    const CREATE = 'medias-create';

    const UPDATE = 'medias-update';

    const DELETE = 'medias-delete';

    public static function load()
    {
        Gate::define(self::GET_ALL, function (User $authUser) {
            return true;
            // $authUser->hasPermissionTo(UserPermission::MEDIA_READ_ANY) ||
            // $authUser->id == $id;
        });

        Gate::define(self::GET, function (User $authUser, int $id) {
            return
                $authUser->hasPermissionTo(UserPermission::MEDIA_READ_ANY) ||
                $authUser->id == $id;
        });

        Gate::define(self::CREATE, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::MEDIA_CREATE);
        });

        Gate::define(self::UPDATE, function (User $authUser, int $id) {
            return
                $authUser->hasPermissionTo(UserPermission::MEDIA_UPDATE_ANY) ||
                $authUser->id == $id;
        });

        Gate::define(self::DELETE, function (User $authUser, int $id) {
            return
                $authUser->hasPermissionTo(UserPermission::MEDIA_DELETE_ANY) ||
                $authUser->id == $id;
        });
    }
}
