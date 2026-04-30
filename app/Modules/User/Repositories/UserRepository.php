<?php

namespace App\Modules\User\Repositories;

use App\Models\User;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Contracts\RepositoryInterface;
use App\Modules\User\Dtos\UserCreateDto;
use App\Modules\User\Dtos\UserDeleteDto;
use App\Modules\User\Dtos\UserGetAllDto;
use App\Modules\User\Dtos\UserGetDto;
use App\Modules\User\Dtos\UserUpdateDto;
use App\Modules\User\Exceptions\UserRepositoryException;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Throwable;

class UserRepository extends BaseRepository implements CatchExceptionInterface, RepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function getByEmail(string $email): ?User
    {
        return $this->catchException(function () use ($email) {
            $user = User::where('email', $email)->first();
            return $user;
        });
    }

    public function get(BaseDto|UserGetDto $dto): ?User
    {
        return $this->catchException(function () use ($dto) {
            $user = User::with($dto->with)->withCount($dto->counts)->find($dto->id);
            if (! $user) {
                throw new ModelNotFoundException('User not found');
            }

            return $user;
        });
    }

    public function getAll(BaseDto|UserGetAllDto $dto): Collection
    {
       
        return $this->catchException(function () use ($dto) {
             throw new ModelNotFoundException('User not founddd');
            $query = User::query();
            $this->model->filter($query, $dto->filters);

            return $query->with($dto->with)->withCount($dto->counts)->orderBy($dto->orderby, $dto->direction)->offset($dto->offset)->limit($dto->limit)->get();
        });
    }

    public function create(BaseDto|UserCreateDto $dto): User
    {

        return $this->catchException(function () use ($dto) {

            return User::create([
                'name' => $dto->name,
                'email' => $dto->email,
                'password' => bcrypt($dto->password),
                'state' => $dto->state,
            ]);
        });
    }

    public function delete(BaseDto|UserDeleteDto $dto): bool
    {
        return $this->catchException(function () use ($dto) {
            $user = User::find($dto->id);
            return $user->delete();
        });
    }

    public function update(BaseDto|UserUpdateDto $dto): User
    {

        return $this->catchException(function () use ($dto) {
            $user = User::findOrFail($dto->id);

            return $user->update(
                $dto->toArray(),
            );
        });
    }

    public function catchException(Closure $operation)
    {
        try {
            return $operation();
        } catch (Throwable $e) {
            throw new UserRepositoryException('Error in ' . $this::class, previous: $e);
        }
    }
}
