<?php

use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\StadiumController;
use App\Http\Controllers\Api\V1\OwnerStadiumController;
use App\Http\Controllers\Api\V1\OwnerController;
use App\Http\Controllers\Api\V1\RentController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\OwnerEarningController;
use App\Http\Controllers\Api\V1\OwnerExpenseController;
use App\Http\Controllers\Api\V1\RentAnnulationController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API Version 1
Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
        Route::post('/login', [AuthController::class, 'login'])->name('login');
        Route::post('/register', [UserController::class, 'register']);
    });

    // handle reservations "rents" routes
    Route::prefix('reservations')->middleware('auth:sanctum')->group(function(){
        Route::post('/create_rent',[RentController::class,'store']);
        Route::get('/get_user_rents',[RentController::class,'index']);
        Route::put('/{rent}',[RentController::class, 'updateByClient']);
        Route::put('/{rent}/status',[RentController::class, 'updateStatusByManager'] )->middleware(['auth:sanctum', 'role:manager']);
        Route::post('/{rent}/cancel-request',[RentAnnulationController::class, 'request']);
        Route::put('cancel-requests/{annulation}',[RentAnnulationController::class, 'decide'])->middleware('role:manager,super_admin');
    });


    Route::get('stadiums/{stadium}/availability', [StadiumController::class, 'availability']);

    // public stadium routes 
    Route::get('stadiums', [StadiumController::class, 'index']);
    Route::get('stadiums/{stadium}', [StadiumController::class, 'show']);
    Route::get('stadiums/{stadium}/availability', [StadiumController::class, 'availability']);

    // Owner routes   // middleware 
    Route::prefix('owner')->middleware(['auth:sanctum','role:owner'])->group(function () {

        Route::get('managers', [OwnerStadiumController::class, 'getManagers']);
        Route::post('stadiums/check-matricule', [OwnerStadiumController::class, 'checkMatricule']);
        Route::post('stadiums/managers', [OwnerStadiumController::class, 'AddManagerStadium']);
        Route::get('users', [OwnerStadiumController::class, 'getUsers']);
        Route::get('stadiums', [OwnerStadiumController::class, 'index']);
        Route::post('stadiums', [OwnerStadiumController::class, 'store']);
        Route::get('stadiums/{stadium}', [OwnerStadiumController::class, 'show']);
        Route::post('stadiums/{stadium}', [OwnerStadiumController::class, 'update']);
        Route::delete('stadiums/{stadium}', [OwnerStadiumController::class, 'destroy']);
    });

    Route::apiResource('owners', OwnerController::class);
    Route::apiResource('rents', RentController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('owner-earnings', OwnerEarningController::class);
    Route::apiResource('owner-expenses', OwnerExpenseController::class);
});
