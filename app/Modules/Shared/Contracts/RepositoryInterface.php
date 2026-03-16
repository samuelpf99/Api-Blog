<?php

namespace App\Modules\Shared\Contracts;

use App\Modules\Shared\Base\BaseDto;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface RepositoryInterface
{

    public function get(BaseDto $dto): Model|null;
    // public function getBy(BaseDto $criteriaDto): Model|null;
    // public function getAll(BaseDto $dto): Collection;
    // public function getAllBy(BaseDto $criteriaDto): Collection;
    // public function create(BaseDto $dto): Model;
    // public function update(BaseDto $dto): Model;
    // public function delete(BaseDto $dto): Model;
}
