<?php

namespace App\Modules\User\Gates;

use App\Models\User;
use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Enums\UserPermission;
use App\Modules\User\Enums\UserRole;
use Illuminate\Support\Facades\Gate;

final class AuthGates implements LoaderInterface
{
    const REGISTER = 'register';

    static function load()
    {
        Gate::define(self::REGISTER, function (User $authUser) {
            return $authUser->hasPermissionTo(UserPermission::USER_CREATE);
        });
    }
}
