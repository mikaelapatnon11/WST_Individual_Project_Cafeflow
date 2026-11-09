<?php

use App\Http\Controllers\Api\V1\CoffeeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Coffee;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// TEMPORARY: delete after testing. Checks that the ApiResponses trait works.
Route::get('/ping', fn () => (new class {
    use \App\Traits\ApiResponses;

    public function run()
    {
        return $this->ok('API is working');
    }
})->run());

Route::get('/products', function () {
    return Coffee::all();
});