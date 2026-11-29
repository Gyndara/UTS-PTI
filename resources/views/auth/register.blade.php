@extends('layouts.auth')

@section('title', 'Registrasi Mahasiswa')

@section('content')
    <div class="card auth-card bg-white">
        <div class="card-body p-4 p-sm-5">
            <div class="mb-4">
                <span class="badge bg-primary mb-2">Pendaftaran Publik</span>
                <h1 class="h4 fw-bold text-navy mb-1">Registrasi Mahasiswa</h1>
                <p class="text-muted small mb-0">Akun yang didaftarkan melalui halaman ini otomatis berstatus sebagai <strong>mahasiswa</strong>.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger small" role="alert">
                    Terdapat kesalahan pada data pendaftaran. Silakan periksa field di bawah.
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-medium">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Contoh: Budi Santoso"
                        required
                        autofocus
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-medium">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="mahasiswa@unikom.ac.id"
                        required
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
                        placeholder="Minimal 8 karakter"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-medium">Konfirmasi Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary fw-medium py-2">Daftar sebagai Mahasiswa</button>
                </div>
            </form>

            <hr class="my-4">

            <p class="text-center small text-muted mb-0">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="text-decoration-none fw-medium">Masuk di sini</a>
            </p>
        </div>
    </div>
@endsection
