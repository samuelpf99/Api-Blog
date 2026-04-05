<?php

namespace App\Modules\Category\Routes;

use App\Modules\Category\Controllers\CategoryResourceController;
use Illuminate\Support\Facades\Route;

class CategoryResourceRoutes
{
    public static function load()
    {
        Route::get('/categories/{id}', [CategoryResourceController::class, 'get']);
        Route::get('/categories', [CategoryResourceController::class, 'getAll']);
        Route::post('/categories', [CategoryResourceController::class, 'create']);
        Route::put('/categories/{id}', [CategoryResourceController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryResourceController::class, 'delete']);
    }
}
