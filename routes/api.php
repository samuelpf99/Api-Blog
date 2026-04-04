<?php

use App\Modules\Category\Controller\CategoryController;
use App\Modules\Comment\Controller\CommentController;
use App\Modules\Post\Controller\PostController;
use App\Modules\Tag\Controller\TagController;
use App\Modules\User\Controller\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/users/{id}', [UserController::class, 'get']);
Route::get('/users', [UserController::class, 'getAll']);
Route::post('/users', [UserController::class, 'create']);
Route::put('/users/{id}', [UserController::class, 'update']);
Route::delete('/users/{id}', [UserController::class, 'delete']);

Route::get('/posts/{id}', [PostController::class, 'get']);
Route::get('/posts', [PostController::class, 'getAll']);
Route::post('/posts', [PostController::class, 'create']);
Route::put('/posts/{id}', [PostController::class, 'update']);
Route::delete('/posts/{id}', [PostController::class, 'delete']);

Route::get('/comments/{id}', [CommentController::class, 'get']);
Route::get('/comments', [CommentController::class, 'getAll']);
Route::post('/comments', [CommentController::class, 'create']);
Route::put('/comments/{id}', [CommentController::class, 'update']);
Route::delete('/comments/{id}', [CommentController::class, 'delete']);


Route::get('/categories/{id}', [CategoryController::class, 'get']);
Route::get('/categories', [CategoryController::class, 'getAll']);
Route::post('/categories', [CategoryController::class, 'create']);
Route::put('/categories/{id}', [CategoryController::class, 'update']);
Route::delete('/categories/{id}', [CategoryController::class, 'delete']);

Route::get('/tags/{id}', [TagController::class, 'get']);
Route::get('/tags', [TagController::class, 'getAll']);
Route::post('/tags', [TagController::class, 'create']);
Route::put('/tags/{id}', [TagController::class, 'update']);
Route::delete('/tags/{id}', [TagController::class, 'delete']);
