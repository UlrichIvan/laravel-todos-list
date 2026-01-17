<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\Todo as TodoController;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Request;

Route::get('/', [LoginController::class, "index"]);
