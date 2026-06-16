<?php

namespace App\Modules\Permission\Repositories;

use App\Modules\Permission\Dtos\PermissionGetAllDto;
use App\Modules\Permission\Dtos\PermissionGetDto;
use App\Modules\Permission\Exceptions\PermissionRepositoryException;
use App\Modules\Permission\Models\Permission;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Throwable;

class PermissionRepository extends BaseRepository implements CatchExceptionInterface
{
    public function __construct(Permission $model)
    {
        parent::__construct($model);
    }

    public function get(BaseDto|PermissionGetDto $dto): Permission
    {
        return $this->catchException(function () use ($dto) {
            $permission = Permission::with($dto->with)->withCount($dto->counts)->findOrFail($dto->id);

            return $permission;
        });
    }

    public function getAll(BaseDto|PermissionGetAllDto $dto): Collection
    {
        return $this->catchException(function () use ($dto) {
            $query = Permission::query();
            $this->model->filter($query, $dto->filters);

            return $query->with($dto->with)->withCount($dto->counts)->orderBy($dto->orderby, $dto->direction)->offset($dto->offset)->limit($dto->limit)->get();
        });
    }

    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (Throwable $e) {
            throw new PermissionRepositoryException('Error in '.$this::class, previous: $e);
        }
    }
}
