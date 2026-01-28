@extends('base')

@section('title',"Todos List")

@section('style')
 <style>
    nav {
        height: 63px;
        max-height: 63px;
    }
    li.add_todo {
        cursor: pointer;
    }
    .todos-list {
        height: calc(100vh - 63px);
        max-height: calc(100vh - 63px);
        overflow-y: auto;
    }
    .todos_done .list-group-item {
        background-color: lightgreen;
        /* color: #112A46; */
        color: #123;
    }
    .todo-actions .btn-show {
        background-color: #044b5b;
    }
    .todo_title {
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .settings-logo{
        top: 0%;
        left: 75%;
    }
    .user-name{
        width: 35px;
        height: 35px;
        display: flex;
        justify-content: center;
        align-items: center;
    }
 </style>
@endsection


@section('content')
    @auth
        <div class="container-fluid text-white text-capitalize px-0">
            <x-nav-bar/>
            <div class="todos-list d-flex justify-content-center text-black">
                @if(!empty($todos))
                   <x-todos-list :todos="$todos"/>
                @else
                   <x-empty-todos-list/>
                @endif
            </div>
        </div>
    @endauth
@endsection

@section('sidebar')
    @parent()
    <h1>todo append to sidebar base template</h1>
@endsection