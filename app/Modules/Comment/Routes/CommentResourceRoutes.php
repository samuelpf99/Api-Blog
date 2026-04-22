<?php

namespace App\Modules\Comment\Routes;

use App\Modules\Comment\Controllers\CommentResourceController;
use App\Modules\Shared\Contracts\LoaderInterface;
use App\Modules\Shared\Contracts\RoutesInterface;
use Illuminate\Support\Facades\Route;

class CommentResourceRoutes implements LoaderInterface
{
    public static function load()
    {
        Route::get('/comments/{id}', [CommentResourceController::class, 'get']);
        Route::get('/comments', [CommentResourceController::class, 'getAll']);
        Route::post('/comments', [CommentResourceController::class, 'create']);
        Route::put('/comments/{id}', [CommentResourceController::class, 'update']);
        Route::delete('/comments/{id}', [CommentResourceController::class, 'delete']);
    }
}
