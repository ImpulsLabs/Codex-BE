<?php

use App\Http\Controllers\Article\ArticleController;
use App\Http\Controllers\Article\PostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Comment\CommentController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->middleware('throttle:auth')->group(function () {
        Route::post('/register', [ RegisterController::class, 'register' ]); // all
        Route::post('/login', [ LoginController::class, 'login' ]); // all 
        Route::post('/logout', [ LogoutController::class, 'logout' ])->middleware('auth:sanctum'); // admin & author
    });

    Route::prefix('categories')->middleware('throttle:categories')->group(function () {
        Route::get('/', [ CategoryController::class, 'index' ]); // all
        Route::get('/{slug}', [ CategoryController::class, 'show' ]); // all
        
        Route::middleware(['auth:sanctum', 'role:admin,author'])->group(function () {
            Route::post('/', [ CategoryController::class, 'store' ]); // admin & author
            Route::put('/{slug}', [ CategoryController::class, 'update' ]); // admin & author
            Route::delete('/{slug}', [ CategoryController::class, 'destroy' ]); // admin & author
        });
    });

    Route::prefix('users')->middleware(['throttle:users', 'auth:sanctum', 'role:admin'])->group(function () {
        Route::get('/{username}', [ UserController::class, 'show' ]); // admin
        Route::get('/', [ UserController::class, 'index' ]); // admin
        Route::put('/{username}', [ UserController::class, 'update' ]); // admin
        Route::delete('/{username}', [ UserController::class, 'destroy' ]); // admin
    });

    Route::prefix('comments')->middleware('throttle:comments')->group(function () {
        Route::post('/', [ CommentController::class, 'store' ])->middleware('throttle:comments-post'); // all

        Route::middleware(['auth:sanctum', 'role:admin,author'])->group(function () {
            Route::get('/', [ CommentController::class, 'index' ]); // ?
            Route::patch('/{id}/approve', [ CommentController::class, 'approve' ]); // admin & author toggle
            Route::delete('/{id}', [ CommentController::class, 'destroy' ]); // admin & author
        });
    });

    Route::prefix('profiles')->middleware(['throttle:profiles', 'auth:sanctum', 'role:admin,author'])->group(function () {
        Route::get('/', [ ProfileController::class, 'me' ]); // admin & author
        Route::get('/{username}', [ ProfileController::class, 'show' ]); // admin & author
        Route::put('/', [ ProfileController::class, 'update' ]); // admin & author
        Route::delete('/', [ ProfileController::class, 'destroy' ]); // admin & author
    });

    Route::prefix('articles')->middleware('throttle:articles')->group(function () {
        Route::get('/', [ ArticleController::class, 'index' ]); // all
        Route::get('/{slug}', [ ArticleController::class, 'show' ]); // all
    });

    Route::prefix('posts')->middleware(['throttle:posts', 'auth:sanctum', 'role:admin,author'])->group(function () {
        Route::get('/', [ PostController::class, 'index' ]);
        Route::post('/', [ PostController::class, 'store' ]);
        Route::post('/{id}', [ PostController::class, 'update' ]);
        Route::delete('/{id}', [ PostController::class, 'destroy' ]);
    });
});
