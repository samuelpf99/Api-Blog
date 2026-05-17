<?php

namespace App\Modules\Role\Actions;

use App\Modules\Role\Dtos\RoleCreateDto;
use App\Modules\Role\Repositories\RoleRepository;
use App\Modules\Shared\Base\BaseAction;
use Illuminate\Support\Facades\DB;

final class RoleCreateAction
{

    public function __construct(protected RoleRepository $roleRepository) {}
    public function execute(RoleCreateDto $dto) {
        try {
            DB::transaction(function(){
              
            });
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
