@extends('base')

@section('title',"Todos List")

@section('style')
    <style>
		input,
		textarea {
			text-transform: capitalize;
		}
		.container-wrapper {
			box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.24);
			border-radius: 20px;
            max-width: 100%!important;
		}
		body {
			overflow: hidden;
		}
		#id_title_error > li {
			list-style-type: none;
			color: red;
		}
		#id_title_error {
			padding-left: 0;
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
        .form-wrapper{
            padding-bottom: 60px;
            padding-top: 60px;

        }
        .todos-list {
            height: calc(100vh - 63px);
            max-height: calc(100vh - 63px);
            overflow-y: auto;
        }
	</style>
@endsection


@section('content')
    @auth
        <div class="container-fluid text-white text-capitalize px-0">
            <x-nav-bar title="edit todo"/>
            <x-edit-todo :todo="$todo"/>
        </div>
    @endauth
@endsection