<?php

use App\Http\Controllers\Auth\SmsResetController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback']);

Route::get('/forgot-password/sms', [SmsResetController::class, 'showRequestForm']);
Route::post('/forgot-password/sms', [SmsResetController::class, 'sendCode']);

Route::get('/reset-password/sms', [SmsResetController::class, 'showResetForm']);
Route::post('/reset-password/sms', [SmsResetController::class, 'resetPassword']);

Route::get('/password/sms', [PasswordController::class, 'showSmsRequestForm'])
;
Route::post('/password/sms', [PasswordController::class, 'sendSmsCode'])->middleware('throttle:3,1');

Route::get('/password/sms/verify', [PasswordController::class, 'showSmsVerifyForm']);
Route::post('/password/sms/verify', [PasswordController::class, 'verifySmsCode']);

Route::post('/password/sms/reset', [PasswordController::class, 'resetWithSms']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
