<?php

namespace App\Modules\Permission\Routes;

use App\Modules\Permission\Controllers\PermissionResourceController;
use App\Modules\Shared\Contracts\LoaderInterface;
use Illuminate\Support\Facades\Route;

class PermissionResourceRoutes implements LoaderInterface
{
    public static function load()
    {
        Route::get('/permissions/{id}', [PermissionResourceController::class, 'get']);
        Route::get('/permissions', [PermissionResourceController::class, 'getAll']);
    }
}
