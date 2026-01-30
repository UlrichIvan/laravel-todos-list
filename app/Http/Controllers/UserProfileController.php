<?php

namespace App\Http\Controllers;

use App\Http\Requests\AvatarRequest;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function updateProfile(Request $request)
    {
        return view("todos.user-profile", ["user" => $request->user()]);
    }
    public function  saveAvatar(AvatarRequest $request)
    {
        try {
            if ($request->hasFile("avatar")) {
                $path = $request->file('avatar')->store("avatars/" . $request->user()->id, "public");
                $user = $request->user();
                $user->photo = $path;
                $user->save();
                return back()->with("success", "avatar save successfully!");
            } else {
                return back();
            }
        } catch (\Throwable $e) {
            return back()->with("error", "error occured, please try agin!");
        }
    }
}
