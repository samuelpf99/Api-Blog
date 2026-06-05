<?php

namespace App\Modules\Auth\Actions;

use App\Modules\Auth\Dtos\UserRegisterDto;
use App\Modules\Auth\Exceptions\UserRegisterActionException;
use App\Modules\User\Models\User;
use App\Modules\User\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;

final class UserRegisterAction
{
    public function __construct(protected UserRepository $userRepository) {}

    public function execute(UserRegisterDto $dto): User
    {
        try {
            return DB::transaction(function () use ($dto) {
                $user = $this->userRepository->create($dto);
                $roleAssigned = $user->assignRole($dto->role);

                return $user;
            });
        } catch (\Throwable $e) {
            throw new UserRegisterActionException('An error ocurred while registering user', previous: $e);
        }
    }
}
