<nav class="navbar navbar-expand-sm navbar-light bg-light sticky-top">
	<div class="container">
		<a class="navbar-brand" href="{{ route('home') }}"><img src="{{ asset('image/favicon.jpg') }}" width="30" height="30" class="rounded-circle">Blood Bank</a>

          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar"><i class="fas fa-align-left"></i></span>
          </button>

          <div class="collapse navbar-collapse" id="collapsibleNavbar">

        @auth

        @if (Auth::user()->user_type == 'hospital')

		<ul class="navbar-nav ml-auto">
			<li class="nav-item">
				<a class="nav-link btn btn-light" href="{{ route('hospital.add_blood_sample') }}">Add blood info</a>
            </li>
            <li class="nav-item">
                <a class="nav-link btn btn-light" href="{{ route('hospital.view_requests') }}">Blood Request</a>
            </li>
			<li class="nav-item">
				<a class="nav-link btn btn-light" href="{{ route('hospital.blood_samples') }}">Available blood samples</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link btn font-weight-bold"><img src="{{ asset('image/hospital.png') }}" width="15" height="15" class="rounded-circle"><mark>{{ Auth::user()->name }}</mark></a>
            </li>
            <li class="nav-item">
                <a class="nav-link btn btn-danger btn-sm font-weight-bold" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>

        @elseif (Auth::user()->user_type == 'receiver')

        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link btn btn-light" href="{{ route('blood_sample.sent_requests') }}">Sent Blood Request</a>
            </li>
            <li class="nav-item">
                <a class="nav-link btn btn-light" href="{{ route('blood_samples') }}">Available blood samples</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link btn font-weight-bold"><img src="{{ asset('image/user.png')}}" width="15" height="15" class="rounded-circle"> <mark>{{ Auth::user()->name ?? "User" }}</mark></a>
            </li>
            <li class="nav-item">
                <a class="nav-link btn btn-danger btn-sm font-weight-bold" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>

        @endif

        @else

        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link btn btn-light" href="{{ route('blood_samples') }}">Available blood samples</a>
            </li>
            <li class="nav-item">
                <a class="nav-link btn btn-light" href="{{ route('register') }}">Register</a>
            </li>
            <li class="nav-item">
                <a class="nav-link btn btn-light" href="{{ route('login') }}">Login</a>
            </li>
        </ul>
        @endauth

       </div>
    </div>
</nav>