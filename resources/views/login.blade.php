@extends('base')

@section('style')

@endsection
<style>
   input.form-control{
        font-size: 1rem;
    }
     label{
        font-weight: bold;
        font-size: 1.2rem;
     }
</style>
@section('content')
<div class="container">
    <div class="row justify-content-center mt-5 align-items-center overflow-hidden">
        <div class="col d-none d-md-block col-md-4" >
            <img src="{{ asset('assets/png/user_login.png') }}" alt="image" class="img-fluid">
        </div>
        <div class="col-12 col-md-8">
            <form action="#" method="post">
                @csrf
                <h1 class="text-center text-capitalize">User login</h1>
                <div class="form-group mb-3">
                    <label class="form-label text-capitalize" for="email">Enter your email</label>
                    <input type="text" class="form-control" id="email" name="email" placeholder="Email Account">
                </div>
                <div class="form-group mb-3">
                    <label class="form-label text-capitalize" for="email">Enter your password</label>
                    <input type="text" class="form-control" id="password" name="password" placeholder="password Account">
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-3 text-capitalize">
                    login
                </button>
                <a href="#" class="btn btn-danger w-100 mt-3 text-capitalize">
                    login with google
                </a>
            </form>
        </div>
    </div>
</div>
@endsection