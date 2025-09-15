<?php

use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ForgetPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use GuzzleHttp\Middleware;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;

Route::get('/home', function () {
    return view('home');
})->name('home');

Route::get('/', [RegisterController::class, 'index'])->name('signup');
Route::post('signup', [RegisterController::class, 'signupAction'])->name('signup.action');
Route::get('login', [RegisterController::class, 'login'])->name('login');
Route::post('/login', [RegisterController::class, 'loginAction'])->name('login.action');
Route::get('/verify/{token}', [RegisterController::class, 'verifyEmail'])->name('verify.email');
Route::post('/logout', [RegisterController::class, 'logout'])->name('logout');
Route::get('/profile',[RegisterController::class, 'profile'])->Middleware('auth')->name('profile');
Route::post('/profile/update', [RegisterController::class, 'update'])->name('profile.update');

Route::get('/forgot-password', [ForgetPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgetPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');


