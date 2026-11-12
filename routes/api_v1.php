<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CoffeeController;
use App\Http\Controllers\Api\V1\AuthorsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\UserCoffeesController;

// Coffee records belonging to a user
Route::apiResource(
    'users.coffees',
    UserCoffeesController::class
)->only(['index']);

// Public routes: no token needed
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:api')->group(function () {

    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // GET /coffees (list) and GET /coffees/{coffee} (one coffee)
    Route::apiResource('coffee', CoffeeController::class)
    ->only(['index', 'show', 'store', 'destroy']);

    // Authors are read only: list and show
    Route::apiResource('authors', AuthorsController::class)->only(['index', 'show']);

    // Coffees of one user: GET /users/{user}/coffees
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
    
});