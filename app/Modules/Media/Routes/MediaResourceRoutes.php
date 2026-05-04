<?php

namespace App\Modules\Media\Routes;

use App\Modules\Media\Controllers\MediaResourceController;
use App\Modules\Shared\Contracts\LoaderInterface;
use Illuminate\Support\Facades\Route;

class MediaResourceRoutes implements LoaderInterface
{
    public static function load()
    {
        Route::get('/medias/{id}', [MediaResourceController::class, 'get']);
        Route::get('/medias', [MediaResourceController::class, 'getAll']);
        Route::media('/medias', [MediaResourceController::class, 'create']);
        Route::put('/medias/{id}', [MediaResourceController::class, 'update']);
        Route::delete('/medias/{id}', [MediaResourceController::class, 'delete']);
    }
}
