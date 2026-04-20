<?php

namespace App\Modules\Auth\Services;

use App\Models\User;
use App\Modules\Auth\Dtos\UserLoginDto;
use App\Modules\Auth\Dtos\UserRegisterDto;
use App\Modules\Auth\Exceptions\AuthServiceException;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\User\Repositories\UserRepository;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService implements CatchExceptionInterface
{

    public function __construct(protected UserRepository $userRepository) {}

    public function register(UserRegisterDto $dto)
    {
        return  $this->catchException(function () use ($dto) {
            return  DB::transaction(function () use ($dto) {
                $user = $this->userRepository->create($dto);
                if ($user) {
                    $roleAssigned = $user->assignRole($dto->role);
                    return ['success' => true, 'message' => 'User registered successfully', 'data' => null];
                }
                return ['success' => true, 'false' => 'An error ocurred while registering user', 'data' => null];
            });
        });
    }

    public function login(UserLoginDto $dto)
    {
        return  $this->catchException(function () use ($dto) {
            $isAuthenticated = Auth::check();
            if ($isAuthenticated) {
                return ['success' => false, 'message' => 'Already logged, you have to logout to login again', 'data' => null];
            };
            $user = User::where('email', $dto->email)->first();

            if (!$user || !Hash::check($dto->password, $user->password)) {

                return ['success' => false, 'message' => 'Invalid credencials', 'data' => null];
            }
            $revokePreviousTokens = $user->tokens()->delete();
            $token = $user->createToken('token')->plainTextToken;
            return ['success' => true, 'message' => null, 'data' => ['token' => $token]];
        });
    }
    public function logout(Request $request)
    {
        return $this->catchException(function () use ($request) {
            if (Auth::check()) {
                $request->user()->currentAccessToken()->delete();
                return ['success' => true, 'message' => 'User logged out successfully'];
            } else {
                return ['success' => false, 'message' => 'User not authenticated', 'status' => 403];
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
