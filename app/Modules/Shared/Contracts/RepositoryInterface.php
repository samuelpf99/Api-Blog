<?php

namespace App\Modules\Shared\Contracts;

use App\Modules\Shared\Base\BaseDto;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface RepositoryInterface
{
    public function get(BaseDto $dto): ?Model;

    public function getAll(BaseDto $dto): Collection;

    public function create(BaseDto $dto): ?Model;

    public function update(BaseDto $dto): bool;

    public function delete(BaseDto $dto): bool|Model;
}
