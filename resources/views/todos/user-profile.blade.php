@extends('base')

@section('title',"Todos List")

@section('style')
<style>
  nav {
    height: 63px;
    max-height: 63px;
  }
  .todos-list {
    height: calc(100vh - 63px);
    max-height: calc(100vh - 63px);
    overflow-y: auto;
  }
  #id_avatar_error > li {
    list-style: none;
    color: rgb(217, 52, 68);
  }
  #id_avatar_error {
    padding: 0;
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
                <form class="form d-flex justify-content-center align-items-center flex-column" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                            @session('success')
                                <div class="text-success fw-bold fs-5 my-2">
                                    {{session("success")}}
                                </div>
                            @endsession
                            <div class="avatar profile d-flex justify-content-center" title="Your current avatar">
                            @if (!empty($user->photo))
                                <img
                                    width="200"
                                    src="{{$user->avatar($user->photo)}}"
                                    alt="user avatar"
                                />
                            @else
                                <img src="{{ asset('/assets/png/avatar.png') }}" width="200" alt="todo list"/>
                            @endif
                        </div>
                    </div>
                    <div class="form-group mt-2">
                        <input type="file" required name="avatar" id="avatar" class="d-none" accept="image/png, image/jpeg" />
                        <label for="avatar" class="form-label d-block btn btn-outline-primary">
                            change your profile
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary text-capitalize w-100">
                        Save your profile
                    </button>
                    @error('avatar')
                        <small class="text-danger my-2 d-inline-block text-center w-100">
                            {{$message}}
                        </small>
                    @enderror
                       @error('error')
                        <small class="text-danger my-2 d-inline-block text-center w-100">
                            {{$message}}
                        </small>
                    @enderror
                </form>
            </div>
        </div>
    @endauth
@endsection

@section('sidebar')
    @parent()
    <h1>todo append to sidebar base template</h1>
@endsection