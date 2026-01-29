<div class="form-wrapper d-flex align-items-center justify-content-center">
    <div class="container-wrapper mx-4 py-3 w-100">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5 d-none d-md-block">
                    <div class="todo-image">
                        <img
                            src="{{ asset('/assets/png/todo_delete.png') }}"
                            class="w-75"
                            alt="delete todo"
                        />
                    </div>
                </div>
                <div class="col-12 col-md-7">
                    <div class="todo_form w-100 text-capitalize p-3">
                        @session('error')
                            <div class="alert-alert-danger">
                                {{session("error")}}
                            </div>
                        @endsession
                        <h2 class="text-center text-black">Delete todo</h2>
                        <table class="table">
                        <tbody>
                            @foreach ($details() as $key => $value)
                                <tr>
                                    <th scope="row">{{$key}}</th>
                                    <td>
                                        @if (!empty($value))
                                            {{$value}}                    
                                        @else 
                                        @endif
                                    </td>
                                </tr>
                        @endforeach
                        </tbody>
                        </table>
                    </div>
                   <form action="{{ route('user.delete_todo', ['id'=>$todo->id]) }}" method="POST">
                        @csrf
                        <button type="submit"  class="btn btn-danger text-capitalize text-white my-2 w-100">
                            delete todo
                        </button>
                   </form>
                   <a  class="btn btn-info text-white my-2 w-100" href="{{ route('user.todos') }}">
                    cancel
                   </a>
                </div>
            </div>
        </div>
    </div>
</div>