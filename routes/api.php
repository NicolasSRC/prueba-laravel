<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ActivityController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::apiResource('activities', ActivityController::class);
    // Ruta de ejemplo protegida
    Route::get('protected', function () {
        return response()->json(['message' => 'This is a protected route']);
    });
});
