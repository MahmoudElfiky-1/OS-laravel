<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container">
      <a class="navbar-brand" href="#">Auth App</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data   -target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
        {{-- if user is authenticated --}}
            @auth
            <li class="nav-item">
                <span class="nav-link">Hello, {{ Auth::user()->name }}</span>
            </li>
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link">Logout</button>
                </form>
            </li>
            @endauth

            {{-- if user is not authenticated --}}
            @guest
            <li class="nav-item">
                <a class="nav-link" href="{{ route('showLogin') }}">Login</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('showRegister') }}">Register</a>
            </li>
            @endguest
        </ul>
        </div>
    </div>
</nav>
