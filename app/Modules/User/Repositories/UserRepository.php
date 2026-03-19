<?php

namespace App\Modules\User\Repositories;

use App\Models\User;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Contracts\RepositoryInterface;
use App\Modules\User\Dto\UserGetAllDto;
use App\Modules\User\Dto\UserGetDto;
use App\Modules\User\Exceptions\UserRepositoryException;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Throwable;

class UserRepository extends BaseRepository implements RepositoryInterface, CatchExceptionInterface
{

    public function __construct(User $model)
    {
        return parent::__construct($model);
    }

    public function get(BaseDto|UserGetDto $dto): Model|null
    {
        return $this->catchException(function () use ($dto) {
            return User::with($dto->with)->withCount($dto->counts)->find($dto->id);
        });
    }
    public function getAll(BaseDto|UserGetAllDto $dto)
    {
        return $this->catchException(function () use ($dto) {
            return User::query()->with($dto->with)->withCount($dto->counts)->orderBy($dto->orderby, $dto->direction)->offset($dto->offset)->limit($dto->limit)->get();
        });
    }
    // public function getBy(BaseDto $criteriaDto) {}
    // public function getAllBy(BaseDto $criteriaDto) {}
    // public function create(BaseDto $dto) {}
    // public function delete(BaseDto $dto) {}
    // public function update(BaseDto $dto) {}

    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (QueryException $e) {
            throw new UserRepositoryException('Error in user repository', previous: $e);
        } catch (Throwable $e) {
            throw new UserRepositoryException('Error in user repository', previous: $e);
        }
    }
}
