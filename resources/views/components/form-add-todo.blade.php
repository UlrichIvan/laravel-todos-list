<div class="form-wrapper vh-100 vw-100 overflow-auto d-flex align-items-center justify-content-center">
    <div class="container-wrapper mx-4 py-3 w-100">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5 d-none d-md-block">
                    <div class="todo-image">
                        <img src="{{ asset('/assets/png/todo_bg.png') }}" class="w-75" alt="todo_image_logo">
                    </div>
                </div>
                <div class="col-12 col-md-7">
                    <form action="{{ route('user.add_todo') }}" method="POST" class="todo_form w-100 text-capitalize p-3">
                        <h2 class="text-center text-capitalize text-black">Add todo</h2>
                        {{-- display messages --}}
                        <div class="form-group mb-3">
                            <label for="title" class="text-black my-2">title</label>
                            <input required type="text" name="title" value="{{old('title')}}" id="title" class="form-control" placeholder="todo title" autofocus/>
                            @error('title')
                                <small class="text-danger">
                                    {{$message}}
                                </small>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="content" class="text-black my-2">content</label>
                            <textarea name="content" placeholder="todo description" class="form-control" id="content">{{old('content')}}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="expired_at" class="text-black my-2">Expired</label>
                            <input type="datetime-local" value="{{old('expired_at')}}" name="expired_at" placeholder="todo expired date" class="form-control" id="expired_at"/>
                        </div>
                        <button type="submit"  class="btn btn-primary w-100" value="save todo">save todo</button>
                        <a class="btn btn-danger my-2 w-100" href="{{ route('user.todos') }}">Cancel</a>
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>