<?php

namespace App\Modules\User\Routes;

use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\User\Controllers\UserResourceController;
use Illuminate\Support\Facades\Route;

class UserResourceRoutes implements LoaderInterface
{
    public static function load()
    {
        Route::get('/users/{id}', [UserResourceController::class, 'get']);
        Route::get('/users', [UserResourceController::class, 'getAll']);
        Route::post('/users', [UserResourceController::class, 'create']);
        Route::put('/users/{id}', [UserResourceController::class, 'update']);
        Route::delete('/users/{id}', [UserResourceController::class, 'delete']);
    }
}
