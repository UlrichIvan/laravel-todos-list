<div class="container-fluid">
    <div class="row h-100 justify-content-between">
        <div class="col-12 col-lg-6 px-0">
            @if(!empty($todos['notcompleted']))
                <div class="todos_not_done pt-3">
                    <h3 class="text-center">todos list created</h3>
                    <ul class="list-group">
                        @foreach ($todos['notcompleted'] as $todo)
                            <li
                            class="list-group-item d-flex justify-content-between align-items-center todo_not_done m-2"
                            >
                                <div class="container-fluid px-0">
                                    <div class="row justify-content-between align-items-center">
                                        <div class="col-12 col-sm-8">
                                            <div class="todo_title">{{$todo->title}}</div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div
                                            class="todo-actions d-flex d-flex justify-content-start justify-content-sm-end"
                                            >
                                                <a
                                                    class="mx-1"
                                                    href="{% url 'todo_list:edit_todo' todo.id %}"
                                                >
                                                    <div class="todo_action btn btn-primary text-white">
                                                    edit
                                                    </div>
                                                </a>
                                                <a
                                                    class="mx-1"
                                                    href="{% url 'todo_list:details_todo' todo.id %}"
                                                >
                                                    <div class="todo_action btn btn-show text-white">
                                                    show
                                                    </div>
                                                </a>
                                                <a
                                                    class="mx-1"
                                                    href="{% url 'todo_list:delete_todo' todo.id %}"
                                                >
                                                    <div class="todo_action btn btn-danger text-white">
                                                    delete
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="container-fluid h-100">
                    <div class="row align-items-center h-100 justify-content-center">
                        <div class="no-todos col-12">
                        <p class="text-center">
                            yours todos created will be appear here
                        </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-12 col-lg-6 px-0">
            <div class="border-start h-100">
                @if(!empty($todos['completed']))
                    <div class="todos_done pt-3">
                        <h3 class="text-center">todos list completed</h3>
                        <ul class="list-group todos_done">
                            @foreach ($todos['completed'] as $todo)
                                <li class="list-group-item d-flex justify-content-between align-items-center m-2 todo_done fw-bolder">
                                    <div class="container-fluid px-0">
                                        <div class="row justify-content-between align-items-center">
                                            <div class="col-12 col-sm-8">
                                                <div class="todo_title">{{$todo->title}}</div>
                                            </div>
                                            <div class="col-12 col-sm-4">
                                                <div class="todo-actions d-flex justify-content-start justify-content-sm-end">
                                                    <a class="mx-1" href="{% url 'todo_list:edit_todo' todo.id %}">
                                                        <div class="todo_action btn btn-primary text-white">
                                                            edit
                                                        </div>
                                                    </a>
                                                    <a  class="mx-1"  href="{% url 'todo_list:details_todo' todo.id %}">
                                                        <div class="todo_action btn btn-show text-white">
                                                            show
                                                        </div>
                                                    </a>
                                                    <a class="mx-1" href="{% url 'todo_list:delete_todo' todo.id %}">
                                                        <div class="todo_action btn btn-danger text-white">
                                                            delete
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="container-fluid h-100">
                        <div class="row align-items-center h-100 justify-content-center">
                        <div class="no-todos col-12">
                            <p class="text-center">your todos done will be appear here</p>
                        </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>