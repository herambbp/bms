<?php 

namespace App\Http\Routes\v1;

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function() {
    Route::post('otp/get', [AuthController::class, 'sendOtp']);
});