<?php

namespace App\Http\Controllers;

use App\Http\Requests\SignupPostRequest;
use App\Mail\MailActivationAccount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class TodoController extends Controller
{

    public function index(): View
    {
        return view("todos/index");
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
