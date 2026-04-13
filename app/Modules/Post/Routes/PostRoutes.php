<?php

namespace App\Modules\Post\Routes;

use App\Modules\Post\Controllers\PostCreateReactionController;
use App\Modules\Post\Controllers\PostUpdateReactionController;
use App\Modules\Shared\Contracts\RoutesInterface;
use Illuminate\Support\Facades\Route;

class PostRoutes implements RoutesInterface
{
    public  static function load()
    {
        Route::post('/post_reactions', PostCreateReactionController::class);
        Route::put('/post_reactions/{id}', PostUpdateReactionController::class);
    }
}
