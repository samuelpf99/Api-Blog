<?php

namespace App\Modules\Auth\Services;

use App\Models\User;
use App\Modules\Auth\Dto\UserLoginDto;
use App\Modules\Auth\Dto\UserRegisterDto;
use App\Modules\Auth\Exceptions\AuthServiceException;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\User\Exceptions\UserRepositoryException;
use App\Modules\User\Repositories\UserRepository;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService implements CatchExceptionInterface
{

    public function __construct(protected UserRepository $userRepository) {}

    public function register(UserRegisterDto $dto)
    {
        return  $this->catchException(function () use ($dto) {
            return $this->userRepository->create($dto);
        });
    }

    public function login(UserLoginDto $dto)
    {
        return  $this->catchException(function () use ($dto) {
            $user = User::where('email', $dto->email)->first();

            if (!$user || !Hash::check($dto->password, $user->password)) {

                return ['success' => false, 'message' => 'Invalid credencials', 'data' => null];
            }

            $token = $user->createToken('token')->plainTextToken;
            return ['success' => true, 'message' => null, 'data' => ['token' => $token]];
        });
    }

    public function catchException(Closure $operation)
    {
        try {
           return $operation();
        } catch (UserRepositoryException $e) {
            throw new AuthServiceException('Error registering user', previous: $e);
        } catch (\Throwable $e) {
            throw new AuthServiceException('Error registering user', previous: $e);
        }
    }
}
