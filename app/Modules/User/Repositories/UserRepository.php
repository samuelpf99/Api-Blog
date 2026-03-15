<?php

namespace App\Modules\User\Repositories;

use App\Models\User;
use App\Modules\Shared\Base\BaseRepository;
use Illuminate\Database\Eloquent\Model;

class UserRepository extends BaseRepository
{

    public function __construct(User $model)
    {
        return parent::__construct($model);
    }
}
