<nav class="navbar navbar-top navbar-expand navbar-dark ps-0 pe-2 pb-0">
    <div class="container-fluid">
        <span class="navbar-text">Dashboard</span>

        <ul class="navbar-nav align-items-center ms-auto">
            @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        {{ Auth::user()->name }}
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li>
                            <span class="dropdown-item-text">
                                {{ Auth::user()->email }}
                            </span>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('auth.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            @else
                <li class="nav-item">
                    <a class="btn btn-primary btn-sm" href="{{ route('auth.login') }}">
                        Login
                    </a>
                </li>
            @endauth
        </ul>
    </div>
</nav>
