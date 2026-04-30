<?php

namespace App\Modules\Shared\Base;

use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    public function __construct(protected Model $model)
    {
        $this->model = $model;
    }
}
