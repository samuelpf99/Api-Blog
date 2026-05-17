<?php

namespace App\Modules\Role\Routes;

use App\Modules\Role\Controllers\RoleResourceController;
use App\Modules\Shared\Contracts\LoaderInterface;
use Illuminate\Support\Facades\Route;

class RoleResourceRoutes implements LoaderInterface
{
    public static function load()
    {
        Route::get('/roles/{id}', [RoleResourceController::class, 'get']);
        Route::get('/roles', [RoleResourceController::class, 'getAll']);
        Route::post('/roles', [RoleResourceController::class, 'create']);
        Route::put('/roles/{id}', [RoleResourceController::class, 'update']);
        Route::delete('/roles/{id}', [RoleResourceController::class, 'delete']);
    }
}
