<?php

namespace App\Modules\Auth\Actions;

use App\Models\User;
use App\Modules\Auth\Dtos\UserRegisterDto;
use App\Modules\Auth\Exceptions\UserAlreadyLoggedException;
use App\Modules\Auth\Exceptions\UserInvalidCredentialsException;
use App\Modules\Auth\Exceptions\UserLoginActionException;
use App\Modules\Auth\Exceptions\UserRegisterActionException;
use App\Modules\User\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

final class UserLoginAction
{

    public function __construct(protected UserRepository $userRepository) {}
    public function __invoke(UserRegisterDto $dto): array
    {
        try {
            $isAuthenticated = Auth::check();
            if ($isAuthenticated) {
                throw new UserAlreadyLoggedException();
            };
            $user = User::where('email', $dto->email)->first();

            if (!$user || !Hash::check($dto->password, $user->password)) {
                throw new UserInvalidCredentialsException();
            }
            $revokePreviousTokens = $user->tokens()->delete();
            $token = $user->createToken('token')->plainTextToken;
            return ['token' => $token];
        } catch (\Throwable $e) {
            throw new UserLoginActionException('An error ocurred while login user', previous: $e);
        }
    }
}
