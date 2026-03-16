<?php

namespace App\Modules\User\Repositories;

use App\Models\User;
use App\Modules\Shared\Base\BaseDto;
use App\Modules\Shared\Base\BaseRepository;
use App\Modules\Shared\Contracts\CatchExceptionInterface;
use App\Modules\Shared\Contracts\RepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Throwable;

class UserRepository extends BaseRepository implements RepositoryInterface, CatchExceptionInterface
{

    public function __construct(User $model)
    {
        return parent::__construct($model);
    }

    public function get(BaseDto $dto)
    {
        return $this->catchException(function () use ($dto) {
            return User::find($dto->data['id']);
        });
    }
    public function getBy(BaseDto $criteriaDto) {}
    public function getAll(BaseDto $dto) {}
    public function getAllBy(BaseDto $criteriaDto) {}
    public function create(BaseDto $dto) {}
    public function delete(BaseDto $dto) {}
    public function update(BaseDto $dto) {}

    public function catchException(Closure $operation)
    {
        try {
           return $operation();
        } catch (ModelNotFoundException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw $e;
        }
    }
}
