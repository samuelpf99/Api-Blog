<?php

namespace App\Modules\Post\Routes;

use App\Modules\Post\Controllers\PostResourceController;
use App\Modules\Shared\Contracts\RoutesInterface;
use Illuminate\Support\Facades\Route;

class PostResourceRoutes implements RoutesInterface
{
    public  static function load()
    {
        Route::get('/posts/{id}', [PostResourceController::class, 'get']);
        Route::get('/posts', [PostResourceController::class, 'getAll']);
        Route::post('/posts', [PostResourceController::class, 'create']);
        Route::put('/posts/{id}', [PostResourceController::class, 'update']);
        Route::delete('/posts/{id}', [PostResourceController::class, 'delete']);
    }
}
