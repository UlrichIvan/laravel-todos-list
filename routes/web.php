<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\signupController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\UserAccountController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;


Route::middleware("guest")->group(function () {
    // user authentication with credentials
    Route::get('/', [LoginController::class, "index"])->name("user.login");
    Route::post('/', [LoginController::class, "login"])->name("user.login.validate");

    // user authentication and signup with google account
    Route::get('/user/auth/google', [LoginController::class, "google_auth"])->name("user.auth.google");
    Route::get('/auth/google', [LoginController::class, "google_auth_callback"])->name("user.auth.google.callback");

    // user signup credentials
    Route::get('/signup', [signupController::class, "index"])->name("user.signup");
    Route::post('/signup', [signupController::class, "handlerSignup"]);

    // user activation account
    Route::get('/user/activate/account', [UserAccountController::class, "index"])->name("user.activation.account");
    Route::post('/user/activate/account', [UserAccountController::class, "handlerActivationAccount"]);

    // user send new code activation
    Route::get('/user/send/code', [UserAccountController::class, "newCodeActivationAccount"])->name("user.new.code.activation.account");
    Route::post('/user/send/code', [UserAccountController::class, "handlerNewCodeActivationAccount"]);

    // user send new code password
    Route::get('/user/send/password/code', [UserAccountController::class, "newCodePasswordAccount"])
        ->name("user.new.code.password.account");
    Route::post('/user/send/password/code', [UserAccountController::class, "handlerNewCodePasswordAccount"]);

    // user reset password
    Route::get('/user/reset/password', [UserAccountController::class, "resetPasswordAccount"])
        ->name("user.reset.password.account");
    Route::post('/user/reset/password', [UserAccountController::class, "handlerResetPasswordAccount"]);
});

// user todos home page
Route::middleware("auth")->group(function () {
    Route::get('/todos', [TodoController::class, "index"])->name("user.todos");
    Route::post('/logout', [TodoController::class, "logout"])->name("user.logout");

    Route::get('/todos/add', [TodoController::class, "AddTodo"])->name("user.add_todo");
    Route::post('/todos/add', [TodoController::class, "CreateTodo"])->name("user.add_todo");

    Route::get('/todos/show/{id}', [TodoController::class, "show"])->name("user.show_todo");

    Route::get('/todos/edit/{id}', [TodoController::class, "edit"])->name("user.edit_todo");
    Route::post('/todos/edit/{id}', [TodoController::class, "editHandler"]);

    Route::get('/todos/delete/{id}', [TodoController::class, "delete"])->name("user.delete_todo");
    Route::post('/todos/delete/{id}', [TodoController::class, "deleteHandler"]);

    Route::get('/user/profile', [UserProfileController::class, "updateProfile"])->name("user.profile");
    Route::post('/user/profile', [UserProfileController::class, "saveAvatar"]);
});
