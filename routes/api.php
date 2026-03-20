<?php


use App\Models\Post;
use App\Modules\User\Controller\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/users/{id}', [UserController::class, 'get']);
Route::get('/users', [UserController::class, 'getAll']);


