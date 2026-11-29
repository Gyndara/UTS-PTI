@extends('layouts.app')

@section('title', 'Detail Admin - ' . $lab->code)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('admin.labs.index') }}" class="btn btn-sm btn-outline-secondary">
            &larr; Kembali ke Daftar Lab
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('labs.show', $lab) }}" class="btn btn-sm btn-outline-secondary">Lihat di Katalog</a>
            <a href="{{ route('admin.labs.edit', $lab) }}" class="btn btn-sm btn-primary">Edit Laboratorium</a>
            <form
                method="POST"
                action="{{ route('admin.labs.destroy', $lab) }}"
                class="d-inline"
                onsubmit="return confirm('Yakin ingin menghapus laboratorium {{ $lab->code }}?');"
            >
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
        </div>
    </div>

    <div class="card app-card bg-white mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <span class="badge bg-navy fs-6 mb-2">{{ $lab->code }}</span>
                    <h1 class="h3 fw-bold text-navy mb-1">{{ $lab->name }}</h1>
                </div>
                <span class="badge {{ $lab->is_active ? 'bg-success' : 'bg-secondary' }} fs-6">
                    {{ $lab->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

            <p class="text-muted mb-4">{{ $lab->description ?: 'Tidak ada deskripsi tambahan.' }}</p>

            <div class="row g-3 small">
                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light">
                        <div class="text-muted mb-1">Lokasi</div>
                        <div class="fw-semibold text-navy">{{ $lab->location }}</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light">
                        <div class="text-muted mb-1">Kapasitas</div>
                        <div class="fw-semibold text-navy">{{ $lab->capacity }} peserta</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3 bg-light">
                        <div class="text-muted mb-1">Tercatat pada Booking</div>
                        <div class="fw-semibold text-navy">{{ $bookingCount }} booking</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card app-card bg-white">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h2 class="h5 fw-bold text-navy mb-0">Daftar Fasilitas</h2>
            @if (Route::has('admin.lab-facilities.index'))
                <a href="{{ route('admin.lab-facilities.index', ['lab_id' => $lab->id]) }}" class="btn btn-sm btn-outline-primary">
                    Kelola Fasilitas
                </a>
            @endif
        </div>
        <div class="card-body p-0">
            @if (! $hasFacilitiesTable)
                <div class="p-4 text-muted small">
                    Modul fasilitas laboratorium akan tersedia pada Tahap 1E.
                </div>
            @elseif ($facilities->isEmpty())
                <div class="p-4 text-muted small">
                    Belum ada fasilitas yang ditambahkan untuk laboratorium ini.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Fasilitas</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($facilities as $facility)
                                <tr>
                                    <td class="fw-medium">{{ $facility->name }}</td>
                                    <td>{{ $facility->quantity }} unit</td>
                                    <td class="text-muted">{{ $facility->description ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
