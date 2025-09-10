<?php

use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegisterController::class, 'index'])->name('signup');
Route::post('signup', [RegisterController::class, 'signupAction'])->name('signup.action');
Route::get('login', [RegisterController::class, 'login'])->name('login');
Route::post('/login', [RegisterController::class, 'loginAction'])->name('login.action');
Route::get('/verify/{token}', [RegisterController::class, 'verifyEmail'])->name('verify.email');

