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
    <div class="row wrapper mb-5 justify-content-center mt-5 align-items-center rounded p-4">
        <div class="col d-none d-md-block col-md-4" >
            <img src="{{ asset('assets/png/secure.png') }}" alt="image" class="img-fluid">
        </div>
        <div class="col-12 col-md-8">
            <form action="{{ route('user.reset.password.account') }}" method="post">
                @session('success')
                    <div class="alert alert-success text-capitalize text-center">
                        {{session('success')}}
                    </div>
                @endsession

                @session('error')
                    <div class="alert alert-danger text-capitalize text-center">
                        {{session('error')}}
                    </div>
                @endsession
                    
                @csrf
                <h1 class="text-center text-capitalize">reset password account</h1>
                <div class="form-group mb-3">
                    <label class="form-label text-capitalize" for="email">Enter your email</label>
                    <input required type="text" class="form-control" id="email" value="{{old('email')}}" name="email" placeholder="Email Account">
                    @error('email')
                        <small class="text-danger my-0.5"> {{ $message }} </small>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label text-capitalize" for="code">Enter your code email</label>
                    <input required type="text" class="form-control" id="code" name="code" placeholder="code received by email">
                    @error('code')
                        <small class="text-danger my-0.5"> {{ $message }} </small>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label text-capitalize" for="password">Enter your new password</label>
                    <input required type="password" class="form-control" id="password" name="password" placeholder="your new password">
                    @error('password')
                        <small class="text-danger my-0.5"> {{ $message }} </small>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100 my-4 text-capitalize">
                   reset password account
                </button>
            </form>
             <a href="{{route('user.new.code.password.account')}}" class="text-primary w-100 text-capitalize">
                password code expired ? get new code to reset your password
             </a>
        </div>
    </div>
</div>
@endsection