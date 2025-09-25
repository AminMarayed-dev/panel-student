<?php 


use App\Http\Controllers\Api\HealthController;

use App\Http\Controllers\Api\AuthController;

Route::get('health', HealthController::class);


Route::prefix('auth')->group(
    function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);

        Route::middleware('auth:api')->group(function () {
            Route::get('me',       [AuthController::class, 'me']);
            Route::post('logout',  [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
        });
    }
);

