@extends('base')

@section('style')
<style>
   input.form-control{
        font-size: 1rem;
    }
    input::placeholder{
        font-size: 1rem;
        text-transform: capitalize;
    }
     label{
        font-weight: bold;
        font-size: 1.2rem;
     }
     .row.wrapper{
        box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.24);
    border-radius: 20px;
     }
     small{
        font-weight: bold;
        font-size: 1rem;
     }
</style>
@endsection
@section('content')
<div class="container">
    <div class="row wrapper mb-5 justify-content-center mt-5 align-items-center rounded p-4 my-5">
        <div class="col d-none d-md-block col-md-4" >
            <img src="{{ asset('assets/png/user_register.png') }}" alt="image" class="img-fluid">
        </div>
        <div class="col-12 col-md-8">
            <form action="{{ route('user.signup') }}" method="post">
                @session('error_signup')
                    <div class="alert alert-danger text-capitalize text-center">
                        {{session('error_signup')}}
                    </div>
                @endsession
                @csrf
                <h1 class="text-center text-capitalize">User signup</h1>
                 <div class="form-group mb-3">
                    <label class="form-label text-capitalize" for="name">Enter your name</label>
                    <input required type="text" class="form-control" id="name" value="{{old('name')}}" name="name" placeholder="name Account">
                    @error('name')
                        <small class="text-danger my-0.5"> {{ $message }} </small>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label class="form-label text-capitalize" for="email">Enter your email</label>
                    <input required type="text" class="form-control" id="email" value="{{old('email')}}" name="email" placeholder="Email Account">
                    @error('email')
                        <small class="text-danger my-0.5"> {{ $message }} </small>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label class="form-label text-capitalize" for="password">Enter your password</label>
                    <input required type="password" class="form-control" id="password" name="password" placeholder="password Account">
                    @error('password')
                        <small class="text-danger my-0.5"> {{ $message }} </small>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label class="form-label text-capitalize" for="confirm_password">Confirm your password</label>
                    <input required type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="confirm your password Account">
                    @error('confirm_password')
                        <small class="text-danger my-0.5"> {{ $message }} </small>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100 my-4 text-capitalize">
                    signup with credentials
                </button>
                <a href="{{route('user.auth.google',['intent'=>'signup'])}}" class="btn btn-outline-primary w-100 text-capitalize">
                    signup with google account <img width="30" src="{{asset('assets/png/google.png')}}" alt="google">
                </a>
            </form>
             <a href="{{route('user.login')}}" class="text-primary w-100 text-capitalize">
                account already activate ? login into your account
             </a>
        </div>
    </div>
</div>
@endsection