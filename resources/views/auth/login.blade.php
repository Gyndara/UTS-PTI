@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="card auth-card bg-white">
        <div class="card-body p-4 p-sm-5">
            <div class="mb-4">
                <span class="badge bg-navy mb-2">Akses Sistem</span>
                <h1 class="h4 fw-bold text-navy mb-1">Masuk ke Akun Anda</h1>
                <p class="text-muted small mb-0">Gunakan email dan password terdaftar untuk mengakses UNIKOM LAB BOOKING.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger small" role="alert">
                    Periksa kembali data login yang Anda masukkan.
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-medium">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="nama@unikom.ac.id"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-medium">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small" for="remember">Ingat sesi saya</label>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary fw-medium py-2">Masuk</button>
                </div>
            </form>

            <hr class="my-4">

            <p class="text-center small text-muted mb-0">
                Belum punya akun mahasiswa?
                <a href="{{ route('register') }}" class="text-decoration-none fw-medium">Daftar Mahasiswa</a>
            </p>
        </div>
    </div>
@endsection
