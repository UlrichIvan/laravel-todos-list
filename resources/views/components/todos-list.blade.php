<div class="container-fluid">
    <div class="row h-100 justify-content-between">
        <div class="col-12 col-lg-6 px-0">
            @if(!empty($todos['notcompleted']))
                <div class="todos_not_done pt-3">
                    <h3 class="text-center">todos list created</h3>
                    <ul class="list-group">
                        @foreach ($todos['notcompleted'] as $todo)
                           <x-todo-item 
                            :todo="$todo" 
                            type="todo_not_done"
                           />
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
                                <x-todo-item 
                                    :todo="$todo" 
                                    type="todo_done"
                                />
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