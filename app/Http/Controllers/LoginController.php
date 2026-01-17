<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Laravel\Socialite\Socialite;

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
    public function google_auth()
    {
        return Socialite::driver('google')->redirect();
    }
    public function google_auth_callback()
    {
        try {
            $user = Socialite::driver("google")->user();
            $olduser = User::where("google_id", $user->id)->first();
            if ($olduser) {
                return redirect(route("user.todos"));
            } else {
                return redirect(route("user.login"))->with("error_login", "user google account not exists");
            }
        } catch (\Throwable $e) {
            return  redirect(route("user.login"))->with("error_login", "an error occured, please try again");
        }
    }
}
