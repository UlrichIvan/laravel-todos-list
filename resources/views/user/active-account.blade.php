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
            <img src="{{ asset('assets/png/todo_active_account.png') }}" alt="image" class="img-fluid">
        </div>
        <div class="col-12 col-md-8">
            <form action="{{ route('user.activation.account') }}" method="post">
                @session('success')
                    <div class="alert alert-success text-capitalize text-center">
                        {{session('success')}}
                    </div>
                @endsession
                @session('error_activation')
                    <div class="alert alert-danger text-capitalize text-center">
                        {{session('error_activation')}}
                    </div>
                @endsession
                @csrf
                <h1 class="text-center text-capitalize">User activation account</h1>
                <div class="form-group mb-3">
                    <label class="form-label text-capitalize" for="email">Enter your email</label>
                    <input required type="text" class="form-control" id="email" value="{{old('email')}}" name="email" placeholder="Email Account">
                    @error('email')
                        <small class="text-danger my-0.5"> {{ $message }} </small>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label class="form-label text-capitalize" for="code">Enter your code email</label>
                    <input required type="code" class="form-control" id="code" name="code" placeholder="code Account">
                    @error('code')
                        <small class="text-danger my-0.5"> {{ $message }} </small>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100 my-4 text-capitalize">
                   active account
                </button>
            </form>
             <p>
                <a href="{{route('user.login')}}" class="text-primary w-100 text-capitalize">
                    account already activate ? login into your account
                </a>
             </p>
             <p>
                <a href="{{route('user.new.code.activation.account')}}" class="text-primary w-100 text-capitalize">
                code expired ? get new code
                </a>
             </p>
        </div>
    </div>
</div>
@endsection