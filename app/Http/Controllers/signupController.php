<?php

namespace App\Http\Controllers;

use App\Http\Requests\SignupPostRequest;
use App\Mail\MailActivationAccount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class signupController extends Controller
{
    public function index(): View
    {
        return view("signup");
    }
    public function handlerSignup(SignupPostRequest $request)
    {
        try {
            $validated = $request->validated();
            if (User::where("email", $validated['email'])->first() === null) {
                $code = random_int(1000000, 9999999);
                $user = User::create(array_merge($validated, [
                    "password" => Hash::make($validated['password']),
                    "company" => "internal",
                    "email_verified" => false,
                    "code" => Hash::make($code)
                ]));
                Mail::to($user)->send(new MailActivationAccount($user, $code));
                return redirect(route("user.activation.account"))->with("success", "Please check your email to activate your account");
            } else {
                return back()->with("error_signup", "user already exists");
            }
        } catch (\Throwable $e) {
            return back()->with("error_signup", "error occured, please try again");
        }
    }
}
