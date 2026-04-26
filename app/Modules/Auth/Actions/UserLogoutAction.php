<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Exceptions\UserLogoutActionException;
use App\Modules\User\Repositories\UserRepository;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class UserLogoutAction 
{
    public function __construct(protected UserRepository $userRepository) {}
    public function execute(Request $request): bool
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
