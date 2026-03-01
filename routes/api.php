<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/register', [ RegisterController::class, 'register' ]);
        Route::post('/login', [ LoginController::class, 'login' ]);
        Route::post('/logout', [ LogoutController::class, 'logout' ])->middleware('auth:sanctum');
    });

    Route::prefix('categories')->group(function () {
        Route::get('/', [ CategoryController::class, 'index' ]);
        Route::get('/{slug}', [ CategoryController::class, 'show' ]);
        
        Route::middleware(['auth:sanctum'])->group(function () {
            Route::post('/', [ CategoryController::class, 'store' ]);
            Route::put('/{slug}', [ CategoryController::class, 'update' ]);
            Route::delete('/{slug}', [ CategoryController::class, 'destroy' ]);
        });
    });

    Route::prefix('users')->group(function () {
        Route::get('/{username}', [ UserController::class, 'show' ]);
        
        Route::middleware(['auth:sanctum'])->group(function () {
            Route::get('/', [ UserController::class, 'index' ]);
            Route::delete('/{username}', [ UserController::class, 'destroy' ]);
        });
    });
});
