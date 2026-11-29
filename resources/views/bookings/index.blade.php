@extends('layouts.app')

@section('title', 'Booking Saya')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-primary mb-2">Booking Mahasiswa</span>
            <h1 class="h3 fw-bold text-navy mb-1">Daftar Booking Saya</h1>
            <p class="text-muted mb-0">
                Pantau riwayat dan status pengajuan penggunaan laboratorium atas nama <strong>{{ auth()->user()->name }}</strong>.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if (Route::has('labs.index'))
                <a href="{{ route('labs.index') }}" class="btn btn-outline-secondary">Lihat Daftar Lab</a>
            @endif
            <a
                href="{{ Route::has('bookings.create') ? route('bookings.create') : url('/bookings/create') }}"
                class="btn btn-primary"
            >
                + Ajukan Booking
            </a>
        </div>
    </div>

    <div class="card app-card bg-white mb-4">
        <div class="card-body py-3">
            <form
                method="GET"
                action="{{ Route::has('bookings.index') ? route('bookings.index') : url('/bookings') }}"
                class="row g-2 align-items-end"
            >
                <div class="col-12 col-md-4 col-lg-3">
                    <label for="status" class="form-label small fw-medium mb-1">Filter Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $statusKey => $statusMeta)
                            <option value="{{ $statusKey }}" {{ $statusFilter === $statusKey ? 'selected' : '' }}>
                                {{ $statusMeta['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-4 col-lg-3">
                    <label for="booking_date" class="form-label small fw-medium mb-1">Filter Tanggal</label>
                    <input
                        type="date"
                        id="booking_date"
                        name="booking_date"
                        value="{{ $dateFilter }}"
                        class="form-control"
                    >
                </div>

                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                    @if ($statusFilter !== '' || $dateFilter !== '')
                        <a
                            href="{{ Route::has('bookings.index') ? route('bookings.index') : url('/bookings') }}"
                            class="btn btn-outline-secondary"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if ($bookings->isEmpty())
        <div class="card app-card bg-white">
            <div class="card-body p-5 text-center">
                <h2 class="h5 fw-bold text-navy mb-2">Belum ada pengajuan booking</h2>
                <p class="text-muted small mb-3">
                    @if ($statusFilter !== '' || $dateFilter !== '')
                        Tidak ditemukan data booking yang sesuai dengan filter yang dipilih.
                    @else
                        Anda belum memiliki pengajuan penggunaan laboratorium. Ajukan booking pertama Anda sekarang.
                    @endif
                </p>
                <a
                    href="{{ Route::has('bookings.create') ? route('bookings.create') : url('/bookings/create') }}"
                    class="btn btn-sm btn-primary"
                >
                    + Ajukan Booking
                </a>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach ($bookings as $booking)
                @php
                    $badge = $booking->statusBadge();
                @endphp
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card app-card bg-white h-100">
                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <span class="badge bg-navy mb-1">{{ $booking->lab?->code ?? 'LAB' }}</span>
                                    <h2 class="h5 fw-bold text-navy mb-0">
                                        {{ $booking->lab?->name ?? 'Laboratorium tidak tersedia' }}
                                    </h2>
                                </div>
                                <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                            </div>

                            <div class="small text-muted mb-3">
                                <div class="d-flex justify-content-between py-1 border-bottom">
                                    <span>Tanggal</span>
                                    <span class="fw-semibold text-dark">
                                        {{ $booking->booking_date?->format('d/m/Y') ?? '-' }}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between py-1 border-bottom">
                                    <span>Waktu (WIB)</span>
                                    <span class="fw-semibold text-dark">
                                        {{ $booking->formattedTimeRange() }} WIB
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between py-1 border-bottom">
                                    <span>Jumlah Peserta</span>
                                    <span class="fw-semibold text-dark">{{ $booking->participants }} peserta</span>
                                </div>
                            </div>

                            <div class="mb-4 flex-grow-1">
                                <div class="small text-muted mb-1">Keperluan</div>
                                <p class="small mb-0 text-dark">
                                    {{ \Illuminate\Support\Str::limit($booking->purpose, 95) }}
                                </p>
                            </div>

                            <div class="d-flex gap-2 mt-auto pt-2 border-top">
                                <a
                                    href="{{ Route::has('bookings.show') ? route('bookings.show', $booking) : url('/bookings/' . $booking->id) }}"
                                    class="btn btn-sm btn-outline-primary flex-fill"
                                >
                                    Lihat Detail
                                </a>

                                @if ($booking->isCancellableByOwner())
                                    <form
                                        method="POST"
                                        action="{{ Route::has('bookings.cancel') ? route('bookings.cancel', $booking) : url('/bookings/' . $booking->id . '/cancel') }}"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin membatalkan pengajuan booking ini?');"
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
