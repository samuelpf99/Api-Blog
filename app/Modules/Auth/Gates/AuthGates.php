<?php

namespace App\Modules\Auth\Gates;

use App\Models\User;
use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use Illuminate\Support\Facades\Gate;

final class AuthGates implements LoaderInterface
{
    const REGISTER = 'register';

    public static function load()
    {
        Gate::define(self::REGISTER, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::USER_CREATE);
        });
    }
}
