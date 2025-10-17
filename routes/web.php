<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\EmailVerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/forgot-password', [PasswordResetController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'updatePassword'])->name('password.update');

Route::get('/email/verify', [EmailVerificationController::class, 'showVerificationNotice'])->name('verification.notice');
Route::post('/email/verification-notification', [EmailVerificationController::class, 'sendVerificationLink'])->name('verification.send');
Route::get('/email/verify/{token}', [EmailVerificationController::class, 'verifyEmail'])->name('verification.verify');

Route::get('/email/verify', [EmailVerificationController::class, 'showVerificationNotice'])->name('verification.notice');
Route::post('/email/verification-notification', [EmailVerificationController::class, 'sendVerificationLink'])->name('verification.send');
Route::get('/email/verify/{token}', [EmailVerificationController::class, 'verifyEmail'])->name('verification.verify');
Route::get('/email/verification-success', [EmailVerificationController::class, 'showSuccessPage'])->name('verification.success'); // Add this line

Route::get('/', function () {
    return redirect()->route('login');
});