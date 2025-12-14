<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">
            <i class="fas fa-paw me-2"></i>FURSHIELD
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" aria-current="page"
                        href="{{ route('user.index') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('products') ? 'active' : '' }}"
                        href="{{ route('user.products') }}">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('about') ? 'active' : '' }}"
                        href="{{ route('user.aboutus') }}">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('contact-us') ? 'active' : '' }}"
                        href="{{ route('user.contact') }}">Contact Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('faqs') ? 'active' : '' }}"
                        href="{{ route('user.faqs') }}">FAQs</a>
                </li>
            </ul>

            <div class="d-none d-lg-flex align-items-center ms-auto">
                @auth
                    <div class="dropdown me-3">
                        <a class="nav-link user-dropdown-toggle dropdown-toggle" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar me-2">
                                @if(Auth::user()->profile_picture)
                                    <img src="{{ asset(Auth::user()->profile_picture) }}" alt="Profile Picture"
                                        class="rounded-circle user-avatar-img">
                                @else
                                    <i class="fas fa-user-circle"></i>
                                @endif
                            </span>
                            Welcome, {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('user.dashboard') }}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('user.orders') }}">My Orders</a></li>
                            <li><a class="dropdown-item" href="{{ route('user.adoptions') }}">My Adoption Requests</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="{{ route('logout') }}" id="logout-link"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                            </li>
                        </ul>
                    </div>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                    <a href="{{ route('logout') }}" class="btn btn-auth btn-logout"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                @else
                    <div class="dropdown me-3">
                        <a class="nav-link user-dropdown-toggle dropdown-toggle" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar me-2"><i class="fas fa-user-circle"></i></span>
                            Guest User
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('login') }}">Login</a></li>
                        </ul>
                    </div>
                    <a href="{{ route('register') }}" class="btn btn-auth btn-register">Register</a>
                @endauth
            </div>

            <div class="d-lg-none">
                @auth
                    <div class="dropdown">
                        <a class="nav-link user-dropdown-toggle dropdown-toggle" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar me-2">
                                @if(Auth::user()->profile_picture)
                                    <img src="{{ asset(Auth::user()->profile_picture) }}" alt="Profile Picture"
                                        class="rounded-circle user-avatar-img">
                                @else
                                    <i class="fas fa-user-circle"></i>
                                @endif
                            </span>
                            Welcome, {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('user.profile') }}">My Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('user.dashboard') }}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('user.orders') }}">My Orders</a></li>
                            <li><a class="dropdown-item" href="{{ route('user.appointments') }}">My Appointments</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="{{ route('logout') }}" id="mobile-logout-link"
                                    onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">Logout</a>
                            </li>
                        </ul>
                    </div>
                    <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @else
                    <div class="dropdown">
                        <a class="nav-link user-dropdown-toggle dropdown-toggle" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar me-2"><i class="fas fa-user-circle"></i></span>
                            Guest User
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('login') }}">Login</a></li>
                            <li><a class="dropdown-item" href="{{ route('register') }}">Register</a></li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>
<style>
    :root {
        --dark-blue: #0A192F;
        --mid-blue: #112240;
        --accent-blue: #1E3A8A;
        --white: #ffffff;
        --light-gray: #f5f5f5;
        --black: #000000;
        --transition: all 0.3s ease-in-out;
        --radius: 10px;
    }

    .navbar {
        background-color: var(--dark-blue) !important;
        padding: 0.8rem 0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        z-index: 1000;
    }

    .navbar-brand {
        color: var(--white) !important;
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 1.7rem;
    }

    .navbar-brand i {
        color: var(--accent-blue);
    }

    .navbar-nav .nav-link {
        color: var(--white) !important;
        font-weight: 500;
        transition: var(--transition);
        padding: 0.5rem 1rem !important;
        border-radius: var(--radius);
    }

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {

        background-color: rgba(255, 255, 255, 0.1);
    }

    .navbar-toggler {
        border-color: var(--white);
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='white' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    .btn-auth {
        border-radius: var(--radius);
        padding: 0.6rem 1.5rem;
        font-weight: 600;
        font-size: 0.95rem;
        transition: var(--transition);
    }

    .btn-login {
        background-color: var(--accent-blue);
        color: var(--white);
        border: 2px solid var(--accent-blue);
    }

    .btn-login:hover {
        background-color: transparent;
        color: var(--accent-blue);
    }

    .btn-register {
        background-color: transparent;
        color: var(--white);
        border: 2px solid var(--white);
    }

    .btn-register:hover {
        background-color: var(--white);
        color: var(--dark-blue);
    }

    .btn-logout {
        background-color: transparent;
        color: var(--white);
        border: 2px solid var(--white);
    }

    .btn-logout:hover {
        background-color: var(--white);
        color: var(--dark-blue);
    }

    .user-dropdown-toggle {
        color: var(--white) !important;
        display: flex;
        align-items: center;
    }

    .user-dropdown-toggle:hover {
        color: var(--accent-blue) !important;
    }

    .dropdown-menu {
        background-color: var(--dark-blue);
        border: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        border-radius: var(--radius);
    }

    .dropdown-item {
        color: var(--white);
        font-size: 0.9rem;
        padding: 0.6rem 1rem;
        transition: var(--transition);
    }

    .dropdown-item:hover {
        background-color: var(--mid-blue);
        color: var(--accent-blue);
    }

    .dropdown-divider {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .user-avatar {
        font-size: 1.5rem;
    }

    .user-avatar-img {
        width: 1.5rem;
        height: 1.5rem;
        object-fit: cover;
        border: 1px solid white;
    }
</style>

