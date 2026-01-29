<nav class="nav-bar-user bg-dark d-flex justify-content-between bg-dark align-items-center p-2">
	<div class="nav-brand">
		<a href="{{ route('user.todos') }}" class="text-decoration-none">
			<img src="{{ asset('assets/png/brand.png') }}" width="35" alt="todo list"/>
		</a>
		<span class="text-capitalize text-white brand-name">{{$title}}</span>
	</div>
	<ul class="nav-bar-actions list-unstyled d-flex align-items-center mb-0">
		<li class="nav-item logout mx-2 position-relative">
			<span 
                @if (!$user->photo)
                    class="btn border border-0 btn-danger fw-bolder rounded-circle user-name" 
                @endif
                title="{{strtoupper($user->name)}}" 
            >
				@if ($user->photo)
					<img 
                        src="{{$user->photo}}" 
                        width=40 
                        alt="user image" 
                        title="{{strtoupper($user->name)}}" 
                        class="img-fluid rounded-circle"
                    />
				@else
				   {{ucfirst($user->name[0])}}
				@endif
			</span>
			{{-- @if ($canEditProfile())
            <a href="{{ route('user.profile', ['id'=>$user->id]) }}">
                <img 
                    class="position-absolute settings-logo" 
                    title="settings" 
                    width=20 
                    src="{{ asset('/assets/png/settings.png') }}" 
                    alt="settings"
                />
            </a>
			@endif --}}
			
		</li>
		<li class="nav-item logout mx-2" title="logout">
			<form action="{{ route('user.logout') }}" method="POST">
                @csrf
				<button 
                    type="submit" 
                    class="btn btn-outline-success text-capitalize fw-bolder" 
				>
				    log out
			   </button>
			</form>
		</li>
		<li class="nav-item add_todo" title="add todo">
			<a href="{{ route('user.add_todo') }}">
				<img src="{{ asset('/assets/png/plus.png') }}" width="30" alt="add todo"/>
			</a>
		</li>
	</ul>
</nav>