@extends('layouts.app')

@section('title', 'Tambah Laboratorium')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.labs.index') }}" class="btn btn-sm btn-outline-secondary">
            &larr; Kembali ke Daftar Lab
        </a>
    </div>

    <div class="card app-card bg-white">
        <div class="card-header bg-white py-3">
            <h1 class="h4 fw-bold text-navy mb-0">Tambah Laboratorium Baru</h1>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.labs.store') }}" novalidate>
                @csrf

                @include('admin.labs._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Laboratorium</button>
                    <a href="{{ route('admin.labs.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
