@extends('base')

@section('title',"todos")

@section('content')
    <h1>todo content</h1>
@endsection

@section('sidebar')
    @parent()
    <h1>todo append to sidebar base template</h1>
@endsection