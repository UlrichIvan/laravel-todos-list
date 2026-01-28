<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddTodoRequest;
use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TodoController extends Controller
{

    public function index(): View
    {
        $user = Auth::user();
        $todos = $user->todos->all();
        return view("todos/index", compact('todos'));
    }

    public function AddTodo()
    {
        return view("todos.add-todo");
    }

    public function CreateTodo(AddTodoRequest $request)
    {
        try {
            $user = Auth::user();
            $validated = $request->validated();
            Todo::create(array_merge($validated, ["user_id" => $user->id]));
            return back()->with("success", "Todo added successfully, add another todo");
        } catch (\Throwable $th) {
            return back()->with("error", "error occured, please try again");
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
