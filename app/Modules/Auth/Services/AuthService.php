<?php

namespace App\Modules\Auth\Services;

use App\Models\User;
use App\Modules\Auth\Dtos\UserLoginDto;
use App\Modules\Auth\Dtos\UserRegisterDto;
use App\Modules\Auth\Exceptions\AuthServiceException;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Helpers\Result;
use App\Modules\User\Repositories\UserRepository;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService implements CatchExceptionInterface
{

    public function __construct(protected UserRepository $userRepository) {}

    public function register(UserRegisterDto $dto): Result
    {
        return  $this->catchException(function () use ($dto) {
            return DB::transaction(function () use ($dto) {
                $user = $this->userRepository->create($dto);
                if ($user) {
                    $roleAssigned = $user->assignRole($dto->role);
                    return Result::ok(message: 'User registered successfully', status: 201);
                }
                return Result::err(message: 'An error ocurred while registering user');
            });
        });
    }

    public function login(UserLoginDto $dto): Result
    {
        return  $this->catchException(function () use ($dto) {
            $isAuthenticated = Auth::check();
            if ($isAuthenticated) {
                return Result::err(message: 'Already logged, you have to logout to login again', status: Response::HTTP_UNAUTHORIZED);
            };
            $user = User::where('email', $dto->email)->first();

            if (!$user || !Hash::check($dto->password, $user->password)) {
                return Result::err(message: 'Invalid credencials', status: Response::HTTP_UNAUTHORIZED);
            }
            $revokePreviousTokens = $user->tokens()->delete();
            $token = $user->createToken('token')->plainTextToken;
            return Result::ok(message: 'User logged out successfully', data: ['token' => $token]);
        });
    }
    public function logout(Request $request): Result
    {
        return $this->catchException(function () use ($request) {
            if (!Auth::check()) {
                $request->user()->currentAccessToken()->delete();
                return Result::err(message: 'User not authenticated', status: Response::HTTP_UNAUTHORIZED);
            } else {
                return Result::ok(message: 'User logged out successfully');
            }
        });
    }
    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (\Throwable $e) {
            throw new AuthServiceException('Error registering user', previous: $e);
        }
    }
}
