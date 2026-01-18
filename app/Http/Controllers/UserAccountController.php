<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActivationPostRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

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
                $createdAt = Carbon::parse($user->created_at);
                $now = Carbon::now();
                if ($user->email_verified && $user->activated) {
                    return redirect(route("user.login"))->with("success", "account has already activated");
                }
                if (!Hash::check($validated['code'], $user->code)) {
                    return back()->with("error_activation", "invalid code activation account");
                }
                if ($createdAt->diffInSeconds($now) > env("CODE_ACTIVATION_DELAY")) {
                    return back()->with("error_activation", "code activation expired");
                }
                $user->email_verified = true;
                $user->activated = true;
                $user->save();
                return redirect(route("user.login"))->with("success", "account activated successfully");
            } else {
                return back()->with("error_activation", "unable to activate account");
            }
        } catch (\Throwable $e) {
            return back()->with("error_activation", "an error occured, please try again");
        }
    }

    public function newCodeActivationAccount()
    {
        return view("user.new-code-activation-account");
    }
    public function handlerNewCodeActivationAccount()
    {
        dd(request());
    }
}
