<?php

namespace App\Modules\Shared\Contracts;

use App\Modules\Shared\Base\BaseDto;

interface RepositoryInterface
{

    public function get(BaseDto $dto);
    public function getBy(BaseDto $criteriaDto);
    public function getAll(BaseDto $dto);
    public function getAllBy(BaseDto $criteriaDto);
    public function create(BaseDto $dto);
    public function update(BaseDto $dto);
    public function delete(BaseDto $dto);
}
