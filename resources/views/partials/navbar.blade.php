<nav class="navbar navbar-expand-lg navbar-dark bg-navy shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ auth()->check() ? route('dashboard') : url('/') }}">
            UNIKOM LAB BOOKING
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            @auth
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>

                    @if (auth()->user()->isAdmin())
                        <li class="nav-item">
                            @if (Route::has('admin.labs.index'))
                                <a class="nav-link {{ request()->routeIs('admin.labs.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.labs.index') }}">
                                    Kelola Lab
                                </a>
                            @else
                                <span class="nav-link disabled" aria-disabled="true" title="Tersedia setelah modul Lab dibuat">Kelola Lab</span>
                            @endif
                        </li>
                        <li class="nav-item">
                            @if (Route::has('admin.lab-facilities.index'))
                                <a class="nav-link {{ request()->routeIs('admin.lab-facilities.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.lab-facilities.index') }}">
                                    Kelola Fasilitas
                                </a>
                            @else
                                <span class="nav-link disabled" aria-disabled="true" title="Tersedia setelah modul Fasilitas dibuat">Kelola Fasilitas</span>
                            @endif
                        </li>
                        <li class="nav-item">
                            @if (Route::has('admin.bookings.index'))
                                <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.bookings.index') }}">
                                    Kelola Booking
                                </a>
                            @else
                                <span class="nav-link disabled" aria-disabled="true" title="Tersedia setelah integrasi modul Booking">Kelola Booking</span>
                            @endif
                        </li>
                        <li class="nav-item">
                            @if (Route::has('labs.index'))
                                <a class="nav-link {{ request()->routeIs('labs.*') ? 'active fw-semibold' : '' }}" href="{{ route('labs.index') }}">
                                    Katalog Lab
                                </a>
                            @else
                                <span class="nav-link disabled" aria-disabled="true" title="Tersedia setelah modul Lab dibuat">Katalog Lab</span>
                            @endif
                        </li>
                    @else
                        <li class="nav-item">
                            @if (Route::has('labs.index'))
                                <a class="nav-link {{ request()->routeIs('labs.*') ? 'active fw-semibold' : '' }}" href="{{ route('labs.index') }}">
                                    Daftar Lab
                                </a>
                            @else
                                <span class="nav-link disabled" aria-disabled="true" title="Tersedia setelah modul Lab dibuat">Daftar Lab</span>
                            @endif
                        </li>
                        <li class="nav-item">
                            @if (Route::has('bookings.index'))
                                <a class="nav-link {{ request()->routeIs('bookings.index', 'bookings.show') ? 'active fw-semibold' : '' }}" href="{{ route('bookings.index') }}">
                                    Booking Saya
                                </a>
                            @else
                                <span class="nav-link disabled" aria-disabled="true" title="Tersedia setelah integrasi modul Booking">Booking Saya</span>
                            @endif
                        </li>
                        <li class="nav-item">
                            @if (Route::has('bookings.create'))
                                <a class="nav-link {{ request()->routeIs('bookings.create') ? 'active fw-semibold' : '' }}" href="{{ route('bookings.create') }}">
                                    Ajukan Booking
                                </a>
                            @else
                                <span class="nav-link disabled" aria-disabled="true" title="Tersedia setelah integrasi modul Booking">Ajukan Booking</span>
                            @endif
                        </li>
                    @endif
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 ms-lg-3">
                    <div class="text-light small">
                        <span class="fw-medium">{{ auth()->user()->name }}</span>
                        <span class="badge {{ auth()->user()->isAdmin() ? 'bg-info text-dark' : 'bg-primary' }} ms-1 text-uppercase">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                </div>
            @else
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Registrasi</a>
                    </li>
                </ul>
            @endauth
        </div>
    </div>
</nav>
