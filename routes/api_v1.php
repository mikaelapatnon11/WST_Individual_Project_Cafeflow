
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CoffeeController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserCoffeesController;
use App\Http\Controllers\Api\V1\UserController;

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:api')->group(function () {

    // Authentication
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // Coffee management
    Route::apiResource('coffee', CoffeeController::class)
        ->only(['index', 'show', 'store', 'destroy']);

    // Authors (read only)
    Route::apiResource('authors', AuthorsController::class)
        ->only(['index', 'show']);

    // User's coffees
    Route::apiResource('users.coffees', UserCoffeesController::class)
        ->only(['index', 'store', 'destroy'])
        ->scoped();

    Route::put(
        'users/{user}/coffees/{coffee}',
        [UserCoffeesController::class, 'replace']
    )->scopeBindings();

    Route::patch(
        'users/{user}/coffees/{coffee}',
        [UserCoffeesController::class, 'update']
    )->scopeBindings();

    // User management
    Route::apiResource('users', UserController::class)
        ->only(['index', 'store', 'show', 'destroy']);

    Route::put('users/{user}', [UserController::class, 'replace'])
        ->name('users.replace');

    Route::patch('users/{user}', [UserController::class, 'update'])
        ->name('users.update');
});
