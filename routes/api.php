<?php

use App\Http\Controllers\OTPController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register', [OTPController::class, 'register'])->name('register');
Route::get('/verify-otp', [OTPController::class, 'verifyOTP'])->name('verify.email');
Route::post('/resend-otp', [OTPController::class, 'resendOTP'])->name('resend.emali');
Route::post('/forgot-password',[OTPController::class, 'forgotPassword'])->name('forgot.password');
Route::post('/reset-password',[OTPController::class, 'resetPassword'])->name('reset.password');
Route::post('/login', [OTPController::class, 'login'])->name('login');

Route::middleware('auth:api')->group(function () {
    Route::get('/me', [OTPController::class, 'me']);
    Route::post('/update', [OTPController::class, 'updateProfile']);
    Route::delete('/delete', [OTPController::class, 'deleteAccount']);
    Route::post('/logout', [OTPController::class, 'logout']);
});