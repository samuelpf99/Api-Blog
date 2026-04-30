<?php

namespace App\Modules\PostReaction\Routes;

use App\Modules\PostReaction\Controllers\PostReactionResourceController;
use App\Modules\Shared\Contracts\LoaderInterface;
use Illuminate\Support\Facades\Route;

class PostReactionResourceRoutes implements LoaderInterface
{
    public static function load()
    {
        Route::get('/post_reactions/{id}', [PostReactionResourceController::class, 'get']);
        Route::get('/post_reactions', [PostReactionResourceController::class, 'getAll']);
        Route::post('/post_reactions', [PostReactionResourceController::class, 'create']);
        Route::put('/post_reactions/{id}', [PostReactionResourceController::class, 'update']);
        Route::delete('/post_reactions/{id}', [PostReactionResourceController::class, 'delete']);
    }
}
