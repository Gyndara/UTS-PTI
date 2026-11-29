<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Autentikasi') - {{ config('app.name', 'UNIKOM LAB BOOKING') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #f4f6f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .bg-navy {
            background-color: #0f2942;
        }
        .text-navy {
            color: #0f2942;
        }
        .auth-card {
            border: 1px solid #e3e8ef;
            border-radius: 0.75rem;
            box-shadow: 0 0.25rem 1rem rgba(15, 41, 66, 0.08);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-navy shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ url('/') }}">
                UNIKOM LAB BOOKING
            </a>
            <span class="navbar-text text-light small d-none d-sm-inline">
                Sistem Pemesanan Laboratorium Komputer
            </span>
        </div>
    </nav>

    <main class="container py-5 flex-grow-1 d-flex align-items-center justify-content-center">
        <div class="w-100" style="max-width: @yield('max_width', '460px');">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="py-3 text-center text-muted small border-top bg-white">
        <div class="container">
            UNIKOM LAB BOOKING &middot; Waktu Indonesia Barat (WIB)
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
