@extends('base')

@section('title',"todos")

@section('content')
    <h1>todo content</h1>
    <form action="{{ route('user.logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-primary">
            logout
        </button>
    </form>
@endsection

@section('sidebar')
    @parent()
    <h1>todo append to sidebar base template</h1>
@endsection