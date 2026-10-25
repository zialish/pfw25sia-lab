{{-- Sidebar --}}
<nav id="sidebarMenu" class="sidebar bg-gray-800 text-white">
    <div class="p-3">
        <h5>Menu</h5>

        <ul class="nav flex-column">
            <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}"
                    class="nav-link text-white {{ request()->routeIs('dashboard') ? 'bg-primary rounded' : '' }}">
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-person"></i>
                    <p>User</p>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                <a href="{{ route('pelanggan.index') }}"
                    class="nav-link text-white {{ request()->routeIs('pelanggan.*') ? 'bg-primary rounded' : '' }}">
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

            <span class="text-dark">Admin</span>
        </div>
    </div>
</nav>

<style>
    #sidebarMenu .nav-link {
        display: block;
        padding: 10px;
        margin-bottom: 5px;
    }

    #sidebarMenu .nav-link.bg-primary {
        background-color: #0d6efd !important;
        color: white !important;
    }
</style>
