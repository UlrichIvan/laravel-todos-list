<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Laravel\Socialite\Socialite;

class LoginController extends Controller
{
    private $validations = [
        "email" => "required|email",
        "password" => ["required", "regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/", "min:8", "max:120"]
    ];
    private $intents = ["signup", "login"];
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
        try {
            $credentials = $request->validate($this->validations, $this->messages);
            $user = User::where("email", $request->input('email'))->first();
            if (!$user) {
                return back()->with("error_login", "Invalid credentials");
            } else {
                if (Auth::attempt($credentials)) {
                    $request->session()->regenerate();
                    return redirect()->route("user.todos");
                } else {
                    return back()->with("error_login", "Invalid credentials");
                }
            }
        } catch (\Throwable $th) {
            return back()->with("error_login", "error occured, please try again");
        }
    }
    public function google_auth()
    {
        Session::put("intent", request()->get("intent", "login"));
        return Socialite::driver('google')->redirect();
    }
    public function google_auth_callback(Request $request)
    {
        $intent = Session::pull("intent");
        try {
            if (!in_array($intent, $this->intents, true)) {
                return redirect(route("user.login"));
            }
            $user = Socialite::driver("google")->user();
            $olduser = User::where("google_id", $user->id)->first();

            if ($intent === "signup") {
                if ($olduser) {
                    return redirect(route("user.login"))->with("info_login", "user google account already exists");
                } else {
                    $userData = [
                        "google_id" => $user->id,
                        "name" => $user->name,
                        "email" => $user->email,
                        "photo" => $user->avatar,
                        "email_verified" => $user->user["email_verified"],
                        "actived" => $user->user["email_verified"],
                        "company" => "google",
                        "password" => Str::random(16),
                    ];
                    User::create($userData);
                    return redirect(route("user.login"))->with("success", "user create successfully, please login");
                }
            } else {
                if ($olduser && $olduser->email_verified) {
                    Auth::login($olduser);
                    $request->session()->regenerate();
                    return redirect()->route("user.todos");
                } else {
                    return redirect(route("user.login"))->with("error_login", "user google account not exists");
                }
            }
        } catch (\Throwable $e) {
            if ($intent === "login") {
                return  redirect(route("user.login"))->with("error_login", "an error occured, please try again");
            } else {
                return  redirect(route("user.signup"))->with("error_signup", "an error occured, please try again");
            }
        }
    }
}
