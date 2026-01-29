<li class="list-group-item d-flex justify-content-between align-items-center m-2 {{$type}} fw-bolder">
    <div class="container-fluid px-0">
        <div class="row justify-content-between align-items-center">
            <div class="col-12 col-sm-8">
                <div class="todo_title">{{$todo->title}}</div>
            </div>
            <div class="col-12 col-sm-4">
                <div
                class="todo-actions d-flex d-flex justify-content-start justify-content-sm-end"
                >
                    <a class="mx-1" href="{{ route('user.edit_todo', ['id'=>$todo->id]) }}">
                        <div class="todo_action btn btn-primary text-white">
                            edit
                        </div>
                    </a>
                    <a class="mx-1" href="{{ route('user.show_todo', ['id'=>$todo->id]) }}">
                        <div class="todo_action btn btn-show text-white">
                        show
                        </div>
                    </a>
                    <a  class="mx-1" href="{{ route('user.delete_todo', ['id'=>$todo->id]) }}">
                        <div class="todo_action btn btn-danger text-white">
                            delete
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</li>