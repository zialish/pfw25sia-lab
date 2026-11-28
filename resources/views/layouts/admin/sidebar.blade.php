{{-- Sidebar --}}
<nav id="sidebarMenu" class="sidebar bg-gray-800 text-white">
    <div class="p-3">
        <h5>Menu</h5>

        <ul class="nav flex-column">
            <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}"
                    class="nav-link text-white {{ request()->routeIs('dashboard') ? 'bg-primary rounded' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <a href="{{ route('users.index') }}"
                    class="nav-link text-white {{ request()->routeIs('users.*') ? 'bg-primary rounded' : '' }}">
                    <i class="bi bi-person me-2"></i>
                    <span>User</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                <a href="{{ route('pelanggan.index') }}"
                    class="nav-link text-white {{ request()->routeIs('pelanggan.*') ? 'bg-primary rounded' : '' }}">
                    <i class="bi bi-people me-2"></i>
                    <span>Data Pelanggan</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

{{-- Navbar atas --}}
<nav class="navbar navbar-top navbar-expand navbar-dashboard navbar-dark ps-0 pe-2 pb-0">
    <div class="container-fluid px-0">
        <div class="d-flex justify-content-between w-100">
            <form class="navbar-search form-inline">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Search">
                </div>
            </form>
            <div class="dropdown">
                <button class="btn btn-link text-dark text-decoration-none dropdown-toggle" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    {{ Auth::user()->name }}
                </button>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-person-circle me-2"></i>
                            My Profile
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-gear me-2"></i>
                            Settings
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-envelope me-2"></i>
                            Messages
                        </a>
                    </li>

                    <li>
                        <span class="dropdown-item-text">
                            <i class="bi bi-clock me-2"></i>
                            {{ session('last_login') ?? 'Waktu login tidak tersedia' }}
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
            </div>
        </div>
    </div>
</nav>

<style>
    #sidebarMenu .nav-link {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px;
        margin-bottom: 5px;
    }

    #sidebarMenu .nav-link.bg-primary {
        background-color: #0d6efd !important;
        color: white !important;
    }
</style>
