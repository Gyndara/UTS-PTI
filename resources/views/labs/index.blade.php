@extends('layouts.app')

@section('title', 'Katalog Laboratorium')

@push('styles')
<style>
    .lab-code-banner {
        background: linear-gradient(135deg, #0f2942 0%, #19446e 100%);
        color: #ffffff;
        letter-spacing: 0.04em;
        border-top-left-radius: 0.75rem;
        border-top-right-radius: 0.75rem;
    }
</style>
@endpush

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-navy mb-2">Katalog Ruangan</span>
            <h1 class="h3 fw-bold text-navy mb-1">Daftar Laboratorium Komputer</h1>
            <p class="text-muted mb-0">
                @if (auth()->user()->isAdmin())
                    Menampilkan seluruh laboratorium (aktif dan nonaktif) dari database.
                @else
                    Menampilkan laboratorium aktif yang tersedia untuk pengajuan booking.
                @endif
            </p>
        </div>

        <form method="GET" action="{{ route('labs.index') }}" class="d-flex gap-2" role="search">
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                class="form-control"
                placeholder="Cari kode atau nama lab..."
                aria-label="Cari kode atau nama laboratorium"
            >
            <button type="submit" class="btn btn-primary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('labs.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    @if ($search !== '')
        <div class="mb-3 small text-muted">
            Hasil pencarian untuk: <strong>"{{ $search }}"</strong> ({{ $labs->count() }} laboratorium ditemukan)
        </div>
    @endif

    @if ($labs->isEmpty())
        <div class="card app-card bg-white">
            <div class="card-body p-5 text-center">
                <h2 class="h5 fw-bold text-navy mb-2">Laboratorium tidak ditemukan</h2>
                <p class="text-muted small mb-3">
                    @if ($search !== '')
                        Tidak ada laboratorium yang cocok dengan kata kunci "{{ $search }}".
                    @else
                        Belum ada data laboratorium yang tersedia saat ini.
                    @endif
                </p>
                @if ($search !== '')
                    <a href="{{ route('labs.index') }}" class="btn btn-sm btn-outline-primary">Tampilkan Semua Lab</a>
                @endif
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($labs as $lab)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card app-card bg-white h-100 d-flex flex-column">
                        <div class="lab-code-banner p-4 d-flex justify-content-between align-items-center">
                            <span class="display-6 fw-bold mb-0">{{ $lab->code }}</span>
                            <span class="badge {{ $lab->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $lab->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>

                        <div class="card-body d-flex flex-column flex-grow-1 p-4">
                            <h2 class="h5 fw-bold text-navy mb-2">{{ $lab->name }}</h2>

                            @if ($lab->description)
                                <p class="text-muted small mb-3">
                                    {{ \Illuminate\Support\Str::limit($lab->description, 95) }}
                                </p>
                            @endif

                            <ul class="list-unstyled small mb-4 mt-auto">
                                <li class="mb-1">
                                    <span class="text-muted">Lokasi:</span>
                                    <span class="fw-medium">{{ $lab->location }}</span>
                                </li>
                                <li class="mb-1">
                                    <span class="text-muted">Kapasitas:</span>
                                    <span class="fw-medium">{{ $lab->capacity }} peserta</span>
                                </li>
                                @if ($hasFacilitiesTable)
                                    <li>
                                        <span class="text-muted">Fasilitas:</span>
                                        <span class="fw-medium">{{ $lab->facilities_count }} jenis</span>
                                    </li>
                                @endif
                            </ul>

                            <div class="d-flex gap-2">
                                <a href="{{ route('labs.show', $lab) }}" class="btn btn-outline-primary flex-fill">
                                    Detail
                                </a>

                                @if (! auth()->user()->isAdmin())
                                    @if (Route::has('bookings.create'))
                                        <a href="{{ route('bookings.create', ['lab_id' => $lab->id]) }}" class="btn btn-primary flex-fill">
                                            Booking
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-primary flex-fill" disabled title="Tersedia setelah integrasi modul Booking">
                                            Booking
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
