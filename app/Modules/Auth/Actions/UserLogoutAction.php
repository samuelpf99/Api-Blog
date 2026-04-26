<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Dtos\UserRegisterDto;
use App\Modules\Auth\Exceptions\UserLogoutActionException;
use App\Modules\Auth\Exceptions\UserRegisterActionException;
use App\Modules\User\Repositories\UserRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

final class UserLogoutAction
{
    public function __construct(protected UserRepository $userRepository) {}
    public function __invoke(Request $request): bool
    {
        try {
            if (!Auth::check()) {
                $request->user()->currentAccessToken()->delete();
                throw new AuthenticationException();
            } else {
                return true;
            }
        } catch (\Throwable $e) {
            throw new UserLogoutActionException('An error ocurred while login out user', previous: $e);
        }
    }
}
