@extends('layouts.app')

@section('title', 'Proses Booking #' . $booking->id)

@section('content')
    @php
        $badge = $booking->statusBadge();
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a
            href="{{ Route::has('admin.bookings.index') ? route('admin.bookings.index') : url('/admin/bookings') }}"
            class="btn btn-sm btn-outline-secondary"
        >
            &larr; Kembali ke Daftar Booking
        </a>

        @if ($booking->lab && Route::has('admin.labs.show'))
            <a href="{{ route('admin.labs.show', $booking->lab) }}" class="btn btn-sm btn-outline-primary">
                Lihat Lab {{ $booking->lab->code }}
            </a>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <div class="card app-card bg-white h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h1 class="h5 fw-bold text-navy mb-0">Detail Pengajuan Booking #{{ $booking->id }}</h1>
                    <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                </div>
                <div class="card-body p-4">
                    <div class="rounded-3 p-3 text-white mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background: linear-gradient(135deg, #0f2942 0%, #19446e 100%);">
                        <div>
                            <div class="small text-uppercase opacity-75">Laboratorium</div>
                            <div class="h4 fw-bold mb-0">{{ $booking->lab?->code ?? 'LAB' }} &mdash; {{ $booking->lab?->name ?? '-' }}</div>
                            @if ($booking->lab)
                                <div class="small opacity-75">{{ $booking->lab->location }}</div>
                            @endif
                        </div>
                        @if ($booking->lab)
                            <div class="text-md-end">
                                <span class="badge {{ $booking->lab->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $booking->lab->is_active ? 'Lab Aktif' : 'Lab Nonaktif' }}
                                </span>
                                <div class="small mt-1 opacity-75">Kapasitas: {{ $booking->lab->capacity }} peserta</div>
                            </div>
                        @endif
                    </div>

                    <div class="row g-3 small mb-4">
                        <div class="col-sm-6">
                            <div class="border rounded p-3 bg-light h-100">
                                <div class="text-muted mb-1">Mahasiswa Pemohon</div>
                                <div class="fw-semibold text-navy">{{ $booking->user?->name ?? '-' }}</div>
                                <div class="text-muted">{{ $booking->user?->email ?? '-' }}</div>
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
                                <div class="fw-semibold text-navy">
                                    {{ $booking->participants }} peserta
                                    @if ($booking->lab)
                                        <span class="text-muted fw-normal">/ maks. {{ $booking->lab->capacity }}</span>
                                    @endif
                                </div>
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
                            <div class="fw-semibold mb-1">Catatan Admin Tersimpan</div>
                            <div class="small mb-0">{{ $booking->admin_note }}</div>
                        </div>
                    @endif

                    <div class="text-muted small border-top pt-3">
                        Diajukan pada: {{ $booking->created_at?->format('d/m/Y H:i') ?? '-' }} WIB
                        &middot; Diperbarui: {{ $booking->updated_at?->format('d/m/Y H:i') ?? '-' }} WIB
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            @if ($conflictingBookings->isNotEmpty())
                <div class="alert alert-warning mb-4" role="alert">
                    <div class="fw-bold mb-1">Peringatan Bentrok Jadwal</div>
                    <p class="small mb-2">
                        Terdapat pengajuan lain yang aktif pada laboratorium dan rentang waktu yang beririsan:
                    </p>
                    <ul class="small mb-0 ps-3">
                        @foreach ($conflictingBookings as $conflict)
                            @php
                                $conflictBadge = $conflict->statusBadge();
                            @endphp
                            <li class="mb-1">
                                <a
                                    href="{{ Route::has('admin.bookings.show') ? route('admin.bookings.show', $conflict) : url('/admin/bookings/' . $conflict->id) }}"
                                    class="fw-semibold"
                                >
                                    Booking #{{ $conflict->id }}
                                </a>
                                ({{ $conflict->user?->name ?? '-' }} &middot; {{ $conflict->formattedTimeRange() }} WIB)
                                <span class="badge {{ $conflictBadge['class'] }}">{{ $conflictBadge['label'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($booking->isPending())
                <div class="card app-card bg-white mb-4">
                    <div class="card-header bg-white py-3">
                        <h2 class="h6 fw-bold text-success mb-0">Setujui Booking</h2>
                    </div>
                    <div class="card-body p-4">
                        <p class="small text-muted mb-3">
                            Sistem akan memeriksa ulang status aktif laboratorium, kapasitas, dan bentrok jadwal sebelum menyetujui.
                        </p>
                        <form
                            method="POST"
                            action="{{ Route::has('admin.bookings.approve') ? route('admin.bookings.approve', $booking) : url('/admin/bookings/' . $booking->id . '/approve') }}"
                            onsubmit="return confirm('Yakin ingin menyetujui booking #{{ $booking->id }}?');"
                        >
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label for="approve_admin_note" class="form-label small fw-medium">
                                    Catatan Persetujuan (Opsional)
                                </label>
                                <textarea
                                    id="approve_admin_note"
                                    name="admin_note"
                                    rows="2"
                                    maxlength="1000"
                                    class="form-control form-control-sm"
                                    placeholder="Contoh: Silakan gunakan ruangan sesuai jadwal dan jaga kebersihan."
                                >{{ old('admin_note') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100">
                                Setujui Pengajuan Booking
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card app-card bg-white">
                    <div class="card-header bg-white py-3">
                        <h2 class="h6 fw-bold text-danger mb-0">Tolak Booking</h2>
                    </div>
                    <div class="card-body p-4">
                        <form
                            method="POST"
                            action="{{ Route::has('admin.bookings.reject') ? route('admin.bookings.reject', $booking) : url('/admin/bookings/' . $booking->id . '/reject') }}"
                            onsubmit="return confirm('Yakin ingin menolak booking #{{ $booking->id }}?');"
                            novalidate
                        >
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label for="reject_admin_note" class="form-label small fw-medium">
                                    Alasan / Catatan Penolakan <span class="text-danger">*</span>
                                </label>
                                <textarea
                                    id="reject_admin_note"
                                    name="admin_note"
                                    rows="3"
                                    maxlength="1000"
                                    class="form-control @error('admin_note') is-invalid @enderror"
                                    placeholder="Tuliskan alasan penolakan agar dapat dibaca oleh mahasiswa..."
                                    required
                                >{{ old('admin_note') }}</textarea>
                                @error('admin_note')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-danger w-100">
                                Tolak Pengajuan Booking
                            </button>
                        </form>
                    </div>
                </div>
            @elseif ($booking->occupiesScheduleSlot())
                <div class="card app-card bg-white">
                    <div class="card-header bg-white py-3">
                        <h2 class="h6 fw-bold text-navy mb-0">Tindakan Admin</h2>
                    </div>
                    <div class="card-body p-4">
                        <p class="small text-muted mb-3">
                            Booking ini sudah berstatus <strong>Disetujui</strong>. Jika diperlukan (misalnya pemeliharaan mendadak), admin dapat membatalkannya.
                        </p>
                        <form
                            method="POST"
                            action="{{ Route::has('admin.bookings.cancel') ? route('admin.bookings.cancel', $booking) : url('/admin/bookings/' . $booking->id . '/cancel') }}"
                            onsubmit="return confirm('Yakin ingin membatalkan booking #{{ $booking->id }} yang sudah disetujui?');"
                        >
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <label for="cancel_admin_note" class="form-label small fw-medium">
                                    Catatan Pembatalan (Opsional)
                                </label>
                                <textarea
                                    id="cancel_admin_note"
                                    name="admin_note"
                                    rows="2"
                                    maxlength="1000"
                                    class="form-control form-control-sm"
                                    placeholder="Contoh: Laboratorium digunakan untuk pemeliharaan jaringan."
                                >{{ old('admin_note') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-outline-danger w-100">
                                Batalkan Booking
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="card app-card bg-white">
                    <div class="card-body p-4">
                        <h2 class="h6 fw-bold text-navy mb-2">Status Final</h2>
                        <p class="small text-muted mb-0">
                            Booking ini sudah berstatus <strong>{{ $badge['label'] }}</strong> dan tidak memerlukan tindakan persetujuan lebih lanjut.
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
