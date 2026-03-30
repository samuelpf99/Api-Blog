<?php

namespace App\Modules\User\Repositories;

use App\Models\User;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Contracts\RepositoryInterface;
use App\Modules\User\Dto\UserCreateDto;
use App\Modules\User\Dto\UserDeleteDto;
use App\Modules\User\Dto\UserGetAllDto;
use App\Modules\User\Dto\UserGetDto;
use App\Modules\User\Dto\UserUpdateDto;
use App\Modules\User\Exceptions\UserRepositoryException;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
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
    public function getAll(BaseDto|UserGetAllDto $dto): Collection
    {
        return $this->catchException(function () use ($dto) {
            $query = User::query();
            $this->handleFilters($query, $dto->filters);
            return $query->with($dto->with)->withCount($dto->counts)->orderBy($dto->orderby, $dto->direction)->offset($dto->offset)->limit($dto->limit)->get();
        });
    }
    public function create(BaseDto|UserCreateDto $dto): bool
    {

        return $this->catchException(function () use ($dto) {
            $user = User::create([
                'name' => $dto->name,
                'email' => $dto->email,
                'password' => bcrypt($dto->password),
                'state' => $dto->state
            ]);
            return $user ? true : false;
        });
    }
    public function delete(BaseDto|UserDeleteDto $dto): bool
    {
        return $this->catchException(function () use ($dto) {
            $user = User::find($dto->id);
            if ($user) {
                $user->delete();
                return true;
            } else {
                throw new UserRepositoryException('User not found');
            }
        });
    }
    public function update(BaseDto|UserUpdateDto $dto): Model
    {

        return $this->catchException(function () use ($dto) {
            $user = User::find($dto->id);
            if ($user) {
                $user->update(
                    $dto->toUpdateArray(),
                );
                return $user;
            } else {
                throw new ModelNotFoundException('User not found');
            }
        });
    }

    public function handleFilters(Builder $query, array $filters)
    {
        if (empty($filters)) {
            return;
        } else {
            foreach ($filters as $name => $value) {
                if (User::$filters[$name] == 'like') {
                    $query->where($name, 'like', "%$value%");
                } else {
                    $query->where($name, '=', $value);
                }
            }
        }
    }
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
