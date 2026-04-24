<?php

namespace App\Modules\Comment\Gates;

use App\Models\User;
use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Enums\UserRole;
use Illuminate\Support\Facades\Gate;

final class CommentGates implements LoaderInterface
{
    const GET_ALL = 'comment-get-all';
    const GET = 'comment-get';
    const CREATE = 'comment-create';
    const UPDATE = 'comment-update';
    const DELETE = 'comment-delete';

    static function load()
    {
        Gate::define(self::GET_ALL, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::COMMENT_READ_ANY);
        });

        Gate::define(self::GET, function (User $authUser, int $id) {
            return
                $authUser->hasRole(UserRole::Admin) ||
                $authUser->hasPermissionTo(UserPermission::COMMENT_READ_ANY) ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::COMMENT_READ_OWN);
        });

        Gate::define(self::CREATE, function (User $authUser) {
            return
                $authUser->hasPermissionTo(UserPermission::COMMENT_CREATE);
        });

        Gate::define(self::UPDATE, function (User $authUser, int $id) {
            return
                $authUser->hasPermissionTo(UserPermission::COMMENT_UPDATE_ANY)  ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::COMMENT_UPDATE_OWN);
        });

        Gate::define(self::DELETE, function (User $authUser, int $id) {
            return
                $authUser->hasPermissionTo(UserPermission::COMMENT_DELETE_ANY) ||
                $authUser->id == $id && $authUser->hasPermissionTo(UserPermission::COMMENT_DELETE_OWN);
        });
    }
}
