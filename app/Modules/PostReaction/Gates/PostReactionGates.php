<?php

namespace App\Modules\PostReaction\Gates;

use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\Gate;

final class PostReactionGates implements LoaderInterface
{
    const GET_ALL = 'post_reaction-get-all';

    const GET = 'post_reaction-get';

    const CREATE = 'post_reaction-create';

    const UPDATE = 'post_reaction-update';

    const DELETE = 'post_reaction-delete';

    public static function load()
    {
        Gate::define(self::GET_ALL, function (User $authUser) {
            return true;
        });

        Gate::define(self::GET, function (User $authUser, int $id) {
            return true;
        });

        Gate::define(self::CREATE, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::REACTION_CREATE);
        });

        Gate::define(self::UPDATE, function (User $authUser, int $id) {
            return
                $authUser->hasPermissionTo(UserPermission::REACTION_UPDATE_ANY) ||
                $authUser->id == $id;
        });

        Gate::define(self::DELETE, function (User $authUser, int $id) {
            return
                $authUser->hasPermissionTo(UserPermission::REACTION_DELETE_ANY) ||
                $authUser->id == $id;
        });
    }
}
