<?php

namespace App\Modules\Role\Actions;

use App\Models\Role;
use App\Modules\Role\Dtos\RoleCreateDto;
use App\Modules\Role\Exceptions\RoleCreateActionException;
use App\Modules\Role\Repositories\RoleRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

final class RoleCreateAction
{

    public function __construct(protected RoleRepository $roleRepository) {}
    public function execute(RoleCreateDto $dto): Role
    {
        try {
            return DB::transaction(function () use ($dto) {
                $role = $this->roleRepository->create($dto);
                Log::info('Role: ' . $role);
                $role->syncPermissions($dto->permissions);
                return $role;
            });
        } catch (\Throwable $e) {
            throw new RoleCreateActionException('An error ocurred while creating role', previous: $e);
        }
    }
}
