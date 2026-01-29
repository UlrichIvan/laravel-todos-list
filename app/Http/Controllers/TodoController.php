<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddTodoRequest;
use App\Http\Requests\EditTodoRequest;
use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TodoController extends Controller
{

    public function index(): View
    {
        $user = Auth::user();
        $completed = $user->todosCompleted->all();
        $notcompleted = $user->todosNotCompleted->all();
        $todos = compact('completed', 'notcompleted');
        if (empty($completed) && empty($notcompleted)) {
            return view("todos.index");
        }
        return view("todos.index", compact('todos'));
    }

    public function show(Todo $id)
    {
        return view("todos.show", ['todo' => $id]);
    }

    public function edit(Todo $id)
    {
        return view("todos.edit", ['todo' => $id]);
    }

    public function editHandler(EditTodoRequest $request, Todo $id)
    {
        try {
            $validated = $request->validated();
            $id->update($validated);
            return redirect()->route("user.todos");
        } catch (\Throwable $e) {
            return back()->with("error", "error occured, please try again");
        }
    }

    public function delete(Todo $id)
    {
        return view("todos.delete", ['todo' => $id]);
    }

    public function deleteHandler(Todo $id)
    {
        try {
            $id->delete();
            return redirect()->route("user.todos");
        } catch (\Throwable $e) {
            return back()->with("error", "error occured, please try again");
        }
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
