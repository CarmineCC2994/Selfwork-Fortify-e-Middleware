<nav class="navbar navbar-expand-lg border-bottom border-light border-opacity-25" style="background-color: #1e293b;" data-bs-theme="dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('homepage') }}">
            <i class="bi bi-box"></i>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('homepage') ? 'active' : '' }}"
                        @if(request()->routeIs('homepage')) aria-current="page" @endif
                        href="{{ route('homepage') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('aboutUs') ? 'active' : '' }}"
                        href="{{ route('aboutUs') }}">Chi siamo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contacts') ? 'active' : '' }}"
                        href="{{ route('contacts') }}">Contatti</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('posts.index', 'post_create') ? 'active' : '' }}"
                        href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Oggetti 3D
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('posts.index') ? 'active' : '' }}"
                                href="{{ route('posts.index') }}">Tutti gli oggetti 3D</a>
                        </li>
                        @auth
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('post_create') ? 'active' : '' }}"
                                    href="{{ route('post_create') }}">Aggiungi oggetto 3D</a>
                            </li>
                        @endauth
                    </ul>
                </li>

                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('userPanel') ? 'active' : '' }}"
                            href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Ciao, {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('userPanel') }}">Profilo</a></li>
                            <li>
                                <a class="dropdown-item" href="#"
                                    onclick="event.preventDefault(); document.getElementById('form-logout').submit();">
                                    Logout
                                </a>
                            </li>
                        </ul>
                        <form id="form-logout" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('login', 'register') ? 'active' : '' }}"
                            href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Autenticazione
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('register') ? 'active' : '' }}"
                                    href="{{ route('register') }}">Registrati</a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('login') ? 'active' : '' }}"
                                    href="{{ route('login') }}">Login</a>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>