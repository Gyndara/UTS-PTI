@extends('layouts.app')

@section('title', 'Edit Fasilitas - ' . $facility->name)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.lab-facilities.index', ['lab_id' => $facility->lab_id]) }}" class="btn btn-sm btn-outline-secondary">
            &larr; Kembali ke Daftar Fasilitas
        </a>
    </div>

    <div class="card app-card bg-white">
        <div class="card-header bg-white py-3">
            <h1 class="h4 fw-bold text-navy mb-0">Edit Fasilitas: {{ $facility->name }}</h1>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.lab-facilities.update', $facility) }}" novalidate>
                @csrf
                @method('PUT')

                @include('admin.lab-facilities._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Perbarui Fasilitas</button>
                    <a href="{{ route('admin.lab-facilities.index', ['lab_id' => $facility->lab_id]) }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
