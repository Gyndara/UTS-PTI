@extends('layouts.app')

@section('title', $pageTitle)

@section('content')
    <div class="card app-card bg-white">
        <div class="card-body p-4 p-sm-5">
            <span class="badge {{ auth()->user()->isAdmin() ? 'bg-navy' : 'bg-primary' }} mb-2 text-uppercase">
                Role: {{ auth()->user()->role }}
            </span>
            <h1 class="h4 fw-bold text-navy mb-2">{{ $pageTitle }}</h1>
            <p class="text-muted mb-4">{{ $areaDescription }}</p>

            <div class="border rounded p-3 bg-light mb-4">
                <div class="row g-2 small">
                    <div class="col-sm-3 text-muted">Nama</div>
                    <div class="col-sm-9 fw-medium">{{ auth()->user()->name }}</div>
                    <div class="col-sm-3 text-muted">Email</div>
                    <div class="col-sm-9">{{ auth()->user()->email }}</div>
                    <div class="col-sm-3 text-muted">Role</div>
                    <div class="col-sm-9">{{ auth()->user()->role }}</div>
                </div>
            </div>

            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Kembali ke Dashboard</a>
        </div>
    </div>
@endsection
