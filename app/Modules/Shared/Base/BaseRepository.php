<?php

namespace App\Modules\Shared\Base;

use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{

    protected $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function get(BaseDto $dto)
    {
        $query = $this->model->query();
        $query->with($dto->relations);
        $query->withCount($dto->counts);
        return $query->find($dto['id']);
    }
    public function getBy($criteria) {}
    public function getAll($id) {}
    public function getAllBy($criteria) {}
    public function create($data) {}
    public function update($id) {}
    public function delete($id) {}
}
