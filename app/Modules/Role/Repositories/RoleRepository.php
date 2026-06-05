<?php

namespace App\Modules\Role\Repositories;

use App\Modules\Role\Dtos\RoleCreateDto;
use App\Modules\Role\Dtos\RoleDeleteDto;
use App\Modules\Role\Dtos\RoleGetAllDto;
use App\Modules\Role\Dtos\RoleGetDto;
use App\Modules\Role\Dtos\RoleUpdateDto;
use App\Modules\Role\Exceptions\RoleRepositoryException;
use App\Modules\Role\Models\Role;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Contracts\RepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Throwable;

class RoleRepository extends BaseRepository implements CatchExceptionInterface, RepositoryInterface
{
    public function __construct(Role $model)
    {
        parent::__construct($model);
    }

    public function get(BaseDto|RoleGetDto $dto): Role
    {
        return $this->catchException(function () use ($dto) {
            $role = Role::with($dto->with)->withCount($dto->counts)->findOrFail($dto->id);

            return $role;
        });
    }

    public function getAll(BaseDto|RoleGetAllDto $dto): Collection
    {
        return $this->catchException(function () use ($dto) {
            $query = Role::query();
            $this->model->filter($query, $dto->filters);

            return $query->with($dto->with)->withCount($dto->counts)->orderBy($dto->orderby, $dto->direction)->offset($dto->offset)->limit($dto->limit)->get();
        });
    }

    public function create(BaseDto|RoleCreateDto $dto): Role
    {

        return $this->catchException(function () use ($dto) {
            return Role::create([
                'name' => $dto->name,
            ]);
        });
    }

    public function delete(BaseDto|RoleDeleteDto $dto): bool
    {
        return $this->catchException(function () use ($dto) {
            $role = Role::findOrFail($dto->id);

            return $role->delete();
        });
    }

    public function update(BaseDto|RoleUpdateDto $dto): bool
    {

        return $this->catchException(function () use ($dto) {
            $role = Role::findOrFail($dto->id);

            return $role->update(
                $dto->toArray(),
            );
        });
    }

    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (Throwable $e) {
            throw new RoleRepositoryException('Error in '.$this::class, previous: $e);
        }
    }
}
