<?php

namespace App\Modules\Tag\Routes;

use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\Tag\Controllers\TagResourceController;
use Illuminate\Support\Facades\Route;

class TagResourceRoutes implements LoaderInterface
{
    public static function load()
    {
        Route::get('/tags/{id}', [TagResourceController::class, 'get']);
        Route::get('/tags', [TagResourceController::class, 'getAll']);
        Route::post('/tags', [TagResourceController::class, 'create']);
        Route::put('/tags/{id}', [TagResourceController::class, 'update']);
        Route::delete('/tags/{id}', [TagResourceController::class, 'delete']);
    }
}
