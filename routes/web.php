<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, "index"])->name("user.login");
Route::post('/', [LoginController::class, "login"])->name("user.login.validate");
Route::get('/user/auth/google', [LoginController::class, "google_auth"])->name("user.auth.google");
Route::get('/auth/google', [LoginController::class, "google_auth_callback"])->name("user.auth.google.callback");
