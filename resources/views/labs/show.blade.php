@extends('layouts.app')

@section('title', $lab->code . ' - ' . $lab->name)

@section('content')
    <div class="mb-3">
        <a href="{{ route('labs.index') }}" class="btn btn-sm btn-outline-secondary">
            &larr; Kembali ke Katalog Lab
        </a>
    </div>

    <div class="card app-card bg-white mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row g-4 align-items-center">
                <div class="col-12 col-md-4">
                    <div class="rounded-3 p-4 text-center text-white" style="background: linear-gradient(135deg, #0f2942 0%, #19446e 100%);">
                        <div class="small text-uppercase opacity-75 mb-1">Kode Ruangan</div>
                        <div class="display-5 fw-bold mb-2">{{ $lab->code }}</div>
                        <span class="badge {{ $lab->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $lab->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>

                <div class="col-12 col-md-8">
                    <h1 class="h3 fw-bold text-navy mb-2">{{ $lab->name }}</h1>
                    <p class="text-muted mb-4">
                        {{ $lab->description ?: 'Belum ada deskripsi tambahan untuk laboratorium ini.' }}
                    </p>

                    <div class="row g-3 small mb-4">
                        <div class="col-sm-6">
                            <div class="border rounded p-3 bg-light h-100">
                                <div class="text-muted mb-1">Lokasi</div>
                                <div class="fw-semibold text-navy">{{ $lab->location }}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3 bg-light h-100">
                                <div class="text-muted mb-1">Kapasitas Maksimal</div>
                                <div class="fw-semibold text-navy">{{ $lab->capacity }} peserta</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @if (! auth()->user()->isAdmin() && $lab->is_active)
                            @if (Route::has('bookings.create'))
                                <a href="{{ route('bookings.create', ['lab_id' => $lab->id]) }}" class="btn btn-primary">
                                    Ajukan Booking Lab Ini
                                </a>
                            @else
                                <button type="button" class="btn btn-primary" disabled title="Tersedia setelah integrasi modul Booking">
                                    Ajukan Booking Lab Ini
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card app-card bg-white">
        <div class="card-header bg-white py-3">
            <h2 class="h5 fw-bold text-navy mb-0">Fasilitas Laboratorium</h2>
        </div>
        <div class="card-body p-0">
            @if (! $hasFacilitiesTable)
                <div class="p-4 text-muted small">
                    Daftar fasilitas akan tampil setelah modul fasilitas laboratorium (Tahap 1E) diaktifkan.
                </div>
            @elseif ($facilities->isEmpty())
                <div class="p-4 text-muted small">
                    Belum ada data fasilitas yang tercatat untuk laboratorium ini.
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
