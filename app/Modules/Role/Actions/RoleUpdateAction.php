<?php

namespace App\Modules\Role\Actions;

use App\Modules\Role\Dtos\RoleGetDto;
use App\Modules\Role\Dtos\RoleUpdateDto;
use App\Modules\Role\Exceptions\RoleUpdateActionException;
use App\Modules\Role\Models\Role;
use App\Modules\Role\Repositories\RoleRepository;
use Illuminate\Support\Facades\DB;

final class RoleUpdateAction
{
    public function __construct(protected RoleRepository $roleRepository) {}

    public function execute(RoleUpdateDto $dto): Role
    {
        try {
            return DB::transaction(function () use ($dto) {
                $role = $this->roleRepository->get(new RoleGetDto(id: $dto->id, counts: [], with: []));
                $role->syncPermissions($dto->permissions);

                return $role;
            });
        } catch (\Throwable $e) {
            throw new RoleUpdateActionException('An error ocurred while updating role', previous: $e);
        }
    }
}
