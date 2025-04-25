<?php 

namespace App\Http\Routes\v1;

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function() {
    Route::post('otp/get', [AuthController::class, 'sendOtp']);
    Route::post('otp/verify', [AuthController::class, 'verifyOtp']);
});

Route::middleware('auth:api')->group(function() {
    Route::get('/me', function() {
        return response()->json([
            'message' => 'You are authenticated',
            'data' => [
                'user' => auth('api')->user()
            ]
        ]);
    });
});