<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'UNIKOM LAB BOOKING') }}</title>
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
        .app-card {
            border: 1px solid #e3e8ef;
            border-radius: 0.75rem;
            box-shadow: 0 0.15rem 0.65rem rgba(15, 41, 66, 0.06);
        }
        .stat-card {
            border: 1px solid #e3e8ef;
            border-left: 4px solid #0d6efd;
            border-radius: 0.75rem;
            box-shadow: 0 0.15rem 0.65rem rgba(15, 41, 66, 0.05);
        }
        .stat-card-navy {
            border-left-color: #0f2942;
        }
        .stat-card-warning {
            border-left-color: #ffc107;
        }
        .stat-card-success {
            border-left-color: #198754;
        }
    </style>
    @stack('styles')
</head>
<body>
    @include('partials.navbar')

    <main class="container py-4 flex-grow-1">
        @include('partials.alerts')

        @yield('content')
    </main>

    <footer class="py-3 text-center text-muted small border-top bg-white mt-auto">
        <div class="container">
            UNIKOM LAB BOOKING &middot; Waktu Indonesia Barat (WIB)
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
