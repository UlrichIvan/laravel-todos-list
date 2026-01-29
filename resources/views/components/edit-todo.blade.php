<div class="form-wrapper todos-list overflow-auto d-flex align-items-center justify-content-center">
    <div class="container-wrapper mx-4 p-3 w-75">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5 d-none d-md-block">
                    <div class="todo-image">
                        <img src="{{ asset('/assets/png/todo_update.png') }}" class="w-75" alt="edit todo">
                    </div>
                </div>
                <div class="col-12 col-md-7">
                    <form action="{{ route('user.edit_todo', ['id'=>$todo->id]) }}" method="POST" class="todo_form w-100 text-capitalize p-3">
                        <h2 class="text-center text-capitalize text-black">edit todo</h2>
                        @session('error')
                            <div class="alert alert-danger">
                                {{session("error")}}
                            </div>
                        @endsession
                        <div class="form-group mb-3">
                            <label for="title" class="text-black my-2">title</label>
                            <input required type="text" name="title" value="{{$todo->title}}" id="title" class="form-control" placeholder="todo title" autofocus/>
                            @error('title')
                                <small class="text-danger">
                                    {{$message}}
                                </small>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="content" class="text-black my-2">content</label>
                            <textarea name="content" placeholder="todo description" class="form-control" id="content">{{$todo->content}}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="expired_at" class="text-black my-2">Expired</label>
                            <input type="datetime-local" value="{{$todo->expired_at}}" required name="expired_at" placeholder="todo expired date" class="form-control" id="expired_at"/>
                            @error('expired_at')
                                    <small class="text-danger">
                                        {{$message}}
                                    </small>
                            @enderror
                        </div>
                        <div class="form-check mb-3">
                            <input 
                            type="checkbox" 
                            @if ($todo->done)
                                checked                          
                            @endif 
                            name="done" class="form-check-input" id="done"/>
                            <label for="done" class="text-black">Done</label><br>
                            @error('done')
                                    <small class="text-danger">
                                        {{$message}}
                                    </small>
                            @enderror
                        </div>
                        <button type="submit"  class="btn btn-primary w-100 text-capitalize" value="save todo">update todo</button>
                        <a class="btn btn-danger my-2 w-100" href="{{ route('user.todos') }}">Cancel</a>
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>