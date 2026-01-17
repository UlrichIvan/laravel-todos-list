<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    private $validations = [
        "email" => "required|email",
        "password" => ["required", "regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/", "min:8", "max:120"]
    ];
    private $messages = [
        "email.required" => "Email is required",
        "password.required" => "Password is required",
        "password.min" => "Password must be at least 8 characters long",
        "password.max" => "password is very long",
        "password.regex" => "Password must contain at least one uppercase letter, one lowercase letter, one number, and one special character(@,$, !, %, *,?, &)"
    ];

    public function index(): View
    {
        return view("login");
    }
    public function login(Request $request)
    {
        $request->validate($this->validations, $this->messages);
        $user = User::where("email", $request->input('email'))->first();
        if (!!$user) {
            return back()->with("error_login", "Invalid credentials");
        } else {
            if ($user && Hash::check($request->input('password'), $user->password)) {
                dd($user);
            } else {
                return back()->with("error_login", "Invalid credentials");
            }
        }
    }
}
