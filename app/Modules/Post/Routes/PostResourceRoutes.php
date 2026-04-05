<?php

namespace App\Modules\Post\Routes;

use App\Modules\Post\Controllers\PostResourceController;
use Illuminate\Support\Facades\Route;

class PostResourceRoutes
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
