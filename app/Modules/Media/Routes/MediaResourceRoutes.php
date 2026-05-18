<?php

namespace App\Modules\Media\Routes;

use App\Modules\Media\Controllers\MediaResourceController;
use App\Modules\Shared\Contracts\LoaderInterface;
use Illuminate\Support\Facades\Route;

class MediaResourceRoutes implements LoaderInterface
{
    public static function load()
    {
        Route::get('/media/{id}', [MediaResourceController::class, 'get']);
        Route::get('/media', [MediaResourceController::class, 'getAll']);
        Route::post('/media', [MediaResourceController::class, 'create']);
        Route::put('/media/{id}', [MediaResourceController::class, 'update']);
        Route::delete('/media/{id}', [MediaResourceController::class, 'delete']);
    }
}
