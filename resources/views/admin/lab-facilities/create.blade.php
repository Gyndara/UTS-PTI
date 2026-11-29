@extends('layouts.app')

@section('title', 'Tambah Fasilitas Laboratorium')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.lab-facilities.index') }}" class="btn btn-sm btn-outline-secondary">
            &larr; Kembali ke Daftar Fasilitas
        </a>
    </div>

    <div class="card app-card bg-white">
        <div class="card-header bg-white py-3">
            <h1 class="h4 fw-bold text-navy mb-0">Tambah Fasilitas Laboratorium</h1>
        </div>
        <div class="card-body p-4">
            @if ($labs->isEmpty())
                <div class="alert alert-warning mb-0">
                    Belum ada laboratorium terdaftar. <a href="{{ route('admin.labs.create') }}" class="alert-link">Tambahkan laboratorium terlebih dahulu</a>.
                </div>
            @else
                <form method="POST" action="{{ route('admin.lab-facilities.store') }}" novalidate>
                    @csrf

                    @include('admin.lab-facilities._form')

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Fasilitas</button>
                        <a href="{{ route('admin.lab-facilities.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
