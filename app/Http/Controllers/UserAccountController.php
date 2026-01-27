<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActivationPostRequest;
use App\Http\Requests\ResetPasswordPostRequest;
use App\Mail\MailActivationAccount;
use App\Mail\MailResetPassword;
use App\Models\PasswordForget;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserAccountController extends Controller
{
    public function index()
    {
        return view("user.active-account");
    }

    public function handlerActivationAccount(ActivationPostRequest $request)
    {
        try {
            $validated = $request->validated();
            $user = User::where("email", $validated['email'])->first();
            // user exists
            if ($user) {
                $updatedAt = Carbon::parse($user->updated_at);
                $now = Carbon::now();
                if ($user->email_verified && $user->actived) {
                    return redirect(route("user.login"))->with("success", "account has already actived");
                }
                if (!Hash::check($validated['code'], $user->code, [])) {
                    return back()->with("error_activation", "invalid code activation account");
                }
                if ($updatedAt->diffInSeconds($now) > env("CODE_ACTIVATION_DELAY")) {
                    return back()->with("error_activation", "code activation expired");
                }
                $user->email_verified = true;
                $user->actived = true;
                $user->save();
                return redirect(route("user.login"))->with("success", "account actived successfully");
            } else {
                return back()->with("error_activation", "unable to activate account");
            }
        } catch (\Throwable $e) {
            return back()->with("error_activation", "an error occured, please try again");
        }
    }

    public function newCodePasswordAccount()
    {
        return view("user.new-code-password-account");
    }

    public function newCodeActivationAccount()
    {
        return view("user.new-code-activation-account");
    }

    public function handlerNewCodePasswordAccount(Request $request)
    {
        try {
            $validated = $request->validate([
                "email" => "required|email",
            ], [
                "email.required" => "Email is required",
                "email.email" => "invalid email",
            ]);
            $user = User::where([
                "email" => $validated['email'],
                "email_verified" => true,
                "actived" => true,
                "company" => "internal"
            ])->first();
            if (!$user) {
                return back()->with("error_activation", "unable to send reset password account");
            }
            $password = $user->password_forget;
            if (!$password) {
                $code = $this->getCode();
                PasswordForget::create([
                    "email" => $user->email,
                    "code" => Hash::make($code),
                    "user_id" => $user->id,
                ]);
                Mail::to($user)->send(new MailResetPassword($user, $code));
                return redirect(route("user.reset.password.account"))->with("success", "use code received by email to reset your password");
            } else {
                $code = $this->getCode();
                $password->code = Hash::make($code);
                $password->save();
                Mail::to($user)->send(new MailResetPassword($user, $code));
                return redirect(route("user.reset.password.account"))->with("success", "use code received by email to reset your password");
            }
        } catch (\Throwable $e) {
            return back()->with("error_activation", "an error occured, please try again");
        }
    }

    public function handlerNewCodeActivationAccount(Request $request)
    {
        try {
            $validated = $request->validate([
                "email" => "required|email",
            ], [
                "email.required" => "Email is required",
                "email.email" => "invalid email",
            ]);
            $user = User::where("email", $validated['email'])->first();
            if ($user) {
                if ($user->email_verified && $user->actived) {
                    return redirect(route("user.login"))->with("error_activation", "account already actived");
                } else {
                    $code = $this->getCode();
                    Mail::to($user)->send(new MailActivationAccount($user, $code));
                    $user->code = Hash::make($code);
                    $user->save();
                    return redirect(route("user.activation.account"))->with("success", "if your email account exists, you will receive a new code activation account");
                }
            } else {
                return redirect(route("user.activation.account"))->with("success", "if your email account exists, you will receive a new code activation account");
            }
        } catch (\Throwable $e) {
            return back()->with("error_activation", "an error occured, please try again");
        }
    }

    public function resetPasswordAccount(Request $request)
    {
        return view("user.reset-password-account");
    }

    public function handlerResetPasswordAccount(ResetPasswordPostRequest $request)
    {
        try {
            $validated = $request->validated();
            $user = User::where("email", $validated['email'])->first();
            // user exists
            if ($user && $user->email_verified && $user->actived && $user->password_forget) {
                $forgetpwd = $user->password_forget;
                $updatedAt = Carbon::parse($forgetpwd->updated_at);
                $now = Carbon::now();
                if (!Hash::check($validated['code'], $forgetpwd->code, [])) {
                    return back()->with("error", "invalid code activation account");
                }
                if ($updatedAt->diffInSeconds($now) > env("CODE_ACTIVATION_DELAY")) {
                    return back()->with("error", "code activation expired");
                }
                $user->password = Hash::make($validated["password"]);
                $user->save();
                return redirect(route("user.login"))->with("success", "password reset successfully");
            } else {
                return back()->with("error", "unable to reset password account");
            }
        } catch (\Throwable $e) {
            return back()->with("error", "an error occured, please try again");
        }
    }


    private function getCode(): float
    {
        return random_int(100000, 999999);
    }
}
