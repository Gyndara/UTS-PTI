@extends('layouts.app')

@section('title', 'Detail Booking #' . $booking->id)

@section('content')
    @php
        $badge = $booking->statusBadge();
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a
            href="{{ Route::has('bookings.index') ? route('bookings.index') : url('/bookings') }}"
            class="btn btn-sm btn-outline-secondary"
        >
            &larr; Kembali ke Booking Saya
        </a>

        @if ($booking->lab && $booking->lab->is_active && Route::has('labs.show'))
            <a href="{{ route('labs.show', $booking->lab) }}" class="btn btn-sm btn-outline-primary">
                Lihat Detail {{ $booking->lab->code }}
            </a>
        @endif
    </div>

    <div class="card app-card bg-white">
        <div class="card-body p-4 p-md-5">
            <div class="row g-4 align-items-start">
                <div class="col-12 col-md-4">
                    <div class="rounded-3 p-4 text-center text-white" style="background: linear-gradient(135deg, #0f2942 0%, #19446e 100%);">
                        <div class="small text-uppercase opacity-75 mb-1">Kode Laboratorium</div>
                        <div class="display-6 fw-bold mb-2">{{ $booking->lab?->code ?? 'LAB' }}</div>
                        <div class="small opacity-75 mb-3">{{ $booking->lab?->name ?? '-' }}</div>
                        <span class="badge {{ $badge['class'] }} fs-6">{{ $badge['label'] }}</span>
                    </div>

                    @if ($booking->lab)
                        <div class="border rounded p-3 bg-light small mt-3">
                            <div class="text-muted mb-1">Lokasi</div>
                            <div class="fw-semibold text-navy mb-2">{{ $booking->lab->location }}</div>
                            <div class="text-muted mb-1">Kapasitas Ruangan</div>
                            <div class="fw-semibold text-navy">{{ $booking->lab->capacity }} peserta</div>
                        </div>
                    @endif
                </div>

                <div class="col-12 col-md-8">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h1 class="h4 fw-bold text-navy mb-0">Detail Pengajuan Booking #{{ $booking->id }}</h1>
                        <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                    </div>

                    <div class="row g-3 small mb-4">
                        <div class="col-sm-6">
                            <div class="border rounded p-3 bg-light h-100">
                                <div class="text-muted mb-1">Pemohon</div>
                                <div class="fw-semibold text-navy">{{ $booking->user?->name ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3 bg-light h-100">
                                <div class="text-muted mb-1">Tanggal Penggunaan</div>
                                <div class="fw-semibold text-navy">
                                    {{ $booking->booking_date?->format('d/m/Y') ?? '-' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3 bg-light h-100">
                                <div class="text-muted mb-1">Waktu Penggunaan (WIB)</div>
                                <div class="fw-semibold text-navy">{{ $booking->formattedTimeRange() }} WIB</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3 bg-light h-100">
                                <div class="text-muted mb-1">Jumlah Peserta</div>
                                <div class="fw-semibold text-navy">{{ $booking->participants }} peserta</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h2 class="h6 fw-bold text-navy mb-2">Keperluan Penggunaan</h2>
                        <div class="border rounded p-3 bg-light text-dark small">
                            {{ $booking->purpose }}
                        </div>
                    </div>

                    @if ($booking->admin_note)
                        <div class="alert {{ $booking->status === \App\Models\Booking::STATUS_DITOLAK ? 'alert-danger' : 'alert-info' }} mb-4">
                            <div class="fw-semibold mb-1">Catatan Admin</div>
                            <div class="small mb-0">{{ $booking->admin_note }}</div>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-top pt-3">
                        <span class="text-muted small">
                            Diajukan pada: {{ $booking->created_at?->format('d/m/Y H:i') ?? '-' }} WIB
                        </span>

                        @if ($booking->isCancellableByOwner())
                            <form
                                method="POST"
                                action="{{ Route::has('bookings.cancel') ? route('bookings.cancel', $booking) : url('/bookings/' . $booking->id . '/cancel') }}"
                                onsubmit="return confirm('Yakin ingin membatalkan pengajuan booking ini?');"
                            >
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    Batalkan Pengajuan Booking
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
