@auth
    <a href="{{ route('dashboard') }}" class="btn btn-success">
        Dashboard
    </a>
@else
    <a href="{{ route('login') }}" class="btn btn-outline-light">
        Login
    </a>

    <a href="{{ route('register') }}" class="btn btn-primary">
        Register
    </a>
@endauth