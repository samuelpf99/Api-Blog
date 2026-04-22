<?php

namespace App\Modules\Auth\Routes;

use App\Modules\Auth\Controllers\AuthController;
use App\Modules\Shared\Contracts\LoaderInterface;
use Illuminate\Support\Facades\Route;

class AuthRoutes implements LoaderInterface
{
    public static function load()
    {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::get('/logout', [AuthController::class, 'logout']);
    }
}
