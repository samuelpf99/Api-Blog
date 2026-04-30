<?php

namespace App\Modules\Post\Routes;

use App\Modules\Post\Controllers\PostCreateReactionController;
use App\Modules\Post\Controllers\PostReactionController;
use App\Modules\Post\Controllers\PostUpdateReactionController;
use App\Modules\Shared\Contracts\LoaderInterface;
use Illuminate\Support\Facades\Route;

class PostRoutes implements LoaderInterface
{
    public static function load()
    {
        Route::post('/post_reactions', [PostReactionController::class, 'create']);
        Route::put('/post_reactions/{id}', [PostReactionController::class, 'update']);
    }
}
