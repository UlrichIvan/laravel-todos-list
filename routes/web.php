<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, "index"])->name("user.login");
Route::post('/', [LoginController::class, "login"])->name("user.login.validate");
