@extends('layouts.app')

@section('title', 'Detail Fasilitas - ' . $facility->name)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('admin.lab-facilities.index', ['lab_id' => $facility->lab_id]) }}" class="btn btn-sm btn-outline-secondary">
            &larr; Kembali ke Daftar Fasilitas
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.lab-facilities.edit', $facility) }}" class="btn btn-sm btn-primary">Edit Fasilitas</a>
            <form
                method="POST"
                action="{{ route('admin.lab-facilities.destroy', $facility) }}"
                class="d-inline"
                onsubmit="return confirm('Yakin ingin menghapus fasilitas {{ $facility->name }}?');"
            >
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
        </div>
    </div>

    <div class="card app-card bg-white">
        <div class="card-body p-4">
            <span class="badge bg-navy mb-2">{{ $facility->lab->code }}</span>
            <h1 class="h3 fw-bold text-navy mb-3">{{ $facility->name }}</h1>

            <div class="row g-3 small">
                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light">
                        <div class="text-muted mb-1">Laboratorium</div>
                        <div class="fw-semibold text-navy">{{ $facility->lab->code }} — {{ $facility->lab->name }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light">
                        <div class="text-muted mb-1">Jumlah</div>
                        <div class="fw-semibold text-navy">{{ $facility->quantity }} unit</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light">
                        <div class="text-muted mb-1">Keterangan</div>
                        <div class="fw-semibold text-navy">{{ $facility->description ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
