@extends('layouts.auth')

@section('title', $pageTitle)
@section('max_width', '640px')

@section('content')
    <div class="card auth-card bg-white">
        <div class="card-body p-4 p-sm-5">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <span class="badge {{ auth()->user()->isAdmin() ? 'bg-navy' : 'bg-primary' }} mb-2 text-uppercase">
                        Role: {{ auth()->user()->role }}
                    </span>
                    <h1 class="h4 fw-bold text-navy mb-1">{{ $pageTitle }}</h1>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                </form>
            </div>

            <p class="text-muted mb-4">{{ $areaDescription }}</p>

            <div class="border rounded p-3 bg-light mb-4">
                <div class="row g-2 small">
                    <div class="col-sm-4 text-muted">Nama</div>
                    <div class="col-sm-8 fw-medium">{{ auth()->user()->name }}</div>
                    <div class="col-sm-4 text-muted">Email</div>
                    <div class="col-sm-8">{{ auth()->user()->email }}</div>
                    <div class="col-sm-4 text-muted">Role</div>
                    <div class="col-sm-8">{{ auth()->user()->role }}</div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Dashboard</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.index') }}" class="btn btn-primary btn-sm">Uji Halaman Admin</a>
                @else
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary btn-sm">Uji Halaman Mahasiswa</a>
                @endif
            </div>
        </div>
    </div>
@endsection
