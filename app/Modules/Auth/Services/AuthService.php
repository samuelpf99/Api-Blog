<?php

namespace App\Modules\Auth\Services;

use App\Modules\Auth\Dto\UserRegisterDto;
use App\Modules\Auth\Exceptions\AuthServiceException;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\User\Exceptions\UserRepositoryException;
use App\Modules\User\Repositories\UserRepository;
use Closure;

class AuthService implements CatchExceptionInterface
{

    public function __construct(protected UserRepository $userRepository) {}

    public function register(UserRegisterDto $dto)
    {

        return  $this->catchException(function () use ($dto) {
            return $this->userRepository->create($dto);
        });
    }

    public function catchException(Closure $operation)
    {
        try {
            $operation();
        } catch (UserRepositoryException $e) {
            throw new AuthServiceException('Error registering user', previous: $e);
        } catch (\Throwable $e) {
            throw new AuthServiceException('Error registering user', previous: $e);
        }
    }
}
