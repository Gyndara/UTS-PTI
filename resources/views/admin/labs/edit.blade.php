@extends('layouts.app')

@section('title', 'Edit ' . $lab->code)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.labs.index') }}" class="btn btn-sm btn-outline-secondary">
            &larr; Kembali ke Daftar Lab
        </a>
    </div>

    <div class="card app-card bg-white">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h1 class="h4 fw-bold text-navy mb-0">Edit Laboratorium: {{ $lab->code }}</h1>
            <span class="badge {{ $lab->is_active ? 'bg-success' : 'bg-secondary' }}">
                {{ $lab->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.labs.update', $lab) }}" novalidate>
                @csrf
                @method('PUT')

                @include('admin.labs._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Perbarui Laboratorium</button>
                    <a href="{{ route('admin.labs.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
