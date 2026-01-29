<div class="form-wrapper d-flex align-items-center justify-content-center">
    <div class="container-wrapper mx-4 py-3 w-100">
        <div class="container">
        <div class="row align-items-center">
            <div class="col-md-5 d-none d-md-block">
                <div class="todo-image">
                    <img
                        src="{{ asset('/assets/jpg/todo_details.jpg') }}"
                        class="w-75"
                        alt="show todo"
                    />
                </div>
            </div>
            <div class="col-12 col-md-7">
                <div class="todo_form w-100 text-capitalize p-3">
                    <h2 class="text-center">About todo</h2>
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
                <a  class="btn btn-info text-white my-2 w-100" href="{{ route('user.todos') }}">
                    go back
                </a>
            </div>
        </div>
        </div>
    </div>
</div>