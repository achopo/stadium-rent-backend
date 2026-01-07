<?php

use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\StadiumController;
use App\Http\Controllers\Api\V1\OwnerController;
use App\Http\Controllers\Api\V1\RentController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\OwnerEarningController;
use App\Http\Controllers\Api\V1\OwnerExpenseController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API Version 1
Route::prefix('v1')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function() {
    Route::post('/logout', [AuthController::class, 'logout']);
    });

    Route::get('stadiums/{stadium}/availability', [StadiumController::class, 'availability']);

    Route::apiResource('stadiums', StadiumController::class);
    Route::apiResource('owners', OwnerController::class);
    Route::apiResource('rents', RentController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('owner-earnings', OwnerEarningController::class);
    Route::apiResource('owner-expenses', OwnerExpenseController::class);
});
