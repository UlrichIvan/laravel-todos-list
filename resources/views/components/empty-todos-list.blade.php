<div class="container-fluid h-100">
    <div class="row align-items-center h-100 justify-content-center align-items-center">
        <div class="no-todos col-12">
            <div class="no-todo-content d-flex flex-column justify-content-center align-items-center">
                <p>You don't have à todos list</p>
                <a href="{{ route('user.add_todo') }}">
                    <div class="btn btn-success">add todo</div>
                </a>
            </div>
        </div>
    </div>
</div>