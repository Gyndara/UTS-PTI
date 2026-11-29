@extends('layouts.app')

@section('title', 'Kelola Booking')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-navy mb-2">Manajemen Admin</span>
            <h1 class="h3 fw-bold text-navy mb-1">Kelola Pengajuan Booking</h1>
            <p class="text-muted mb-0">
                Tinjau seluruh pengajuan booking laboratorium dari mahasiswa, periksa bentrok jadwal, lalu setujui atau tolak.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if (Route::has('admin.labs.index'))
                <a href="{{ route('admin.labs.index') }}" class="btn btn-outline-secondary">Kelola Lab</a>
            @endif
            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">Dashboard</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card stat-card stat-card-navy bg-white h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Total Booking</div>
                    <div class="h3 fw-bold text-navy mb-0">{{ $summary['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card stat-card-warning bg-white h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Menunggu Persetujuan</div>
                    <div class="h3 fw-bold text-warning mb-0">{{ $summary['menunggu'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card stat-card-success bg-white h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">Disetujui</div>
                    <div class="h3 fw-bold text-success mb-0">{{ $summary['disetujui'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card bg-white h-100" style="border-left-color: #dc3545;">
                <div class="card-body">
                    <div class="text-muted small mb-1">Ditolak / Dibatalkan</div>
                    <div class="h3 fw-bold text-danger mb-0">{{ $summary['ditolak'] + $summary['dibatalkan'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card app-card bg-white mb-4">
        <div class="card-body py-3">
            <form
                method="GET"
                action="{{ Route::has('admin.bookings.index') ? route('admin.bookings.index') : url('/admin/bookings') }}"
                class="row g-2 align-items-end"
            >
                <div class="col-12 col-md-4 col-lg-3">
                    <label for="search" class="form-label small fw-medium mb-1">Cari Mahasiswa / Lab / Keperluan</label>
                    <input
                        type="search"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Nama, email, LAB.1, keperluan..."
                    >
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <label for="status" class="form-label small fw-medium mb-1">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $statusKey => $statusMeta)
                            <option value="{{ $statusKey }}" {{ $statusFilter === $statusKey ? 'selected' : '' }}>
                                {{ $statusMeta['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-3 col-lg-3">
                    <label for="lab_id" class="form-label small fw-medium mb-1">Laboratorium</label>
                    <select id="lab_id" name="lab_id" class="form-select">
                        <option value="">Semua Laboratorium</option>
                        @foreach ($labs as $lab)
                            <option value="{{ $lab->id }}" {{ (string) $labFilter === (string) $lab->id ? 'selected' : '' }}>
                                {{ $lab->code }} &mdash; {{ $lab->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2 col-lg-2">
                    <label for="booking_date" class="form-label small fw-medium mb-1">Tanggal</label>
                    <input
                        type="date"
                        id="booking_date"
                        name="booking_date"
                        value="{{ $dateFilter }}"
                        class="form-control"
                    >
                </div>

                <div class="col-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    @if ($search !== '' || $statusFilter !== '' || $labFilter !== null || $dateFilter !== '')
                        <a
                            href="{{ Route::has('admin.bookings.index') ? route('admin.bookings.index') : url('/admin/bookings') }}"
                            class="btn btn-outline-secondary"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card app-card bg-white">
        <div class="card-body p-0">
            @if ($bookings->isEmpty())
                <div class="p-5 text-center">
                    <h2 class="h5 fw-bold text-navy mb-2">Belum ada data booking</h2>
                    <p class="text-muted small mb-0">
                        @if ($search !== '' || $statusFilter !== '' || $labFilter !== null || $dateFilter !== '')
                            Tidak ada data booking yang cocok dengan filter yang dipilih.
                        @else
                            Belum ada pengajuan booking laboratorium dari mahasiswa.
                        @endif
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Laboratorium</th>
                                <th>Mahasiswa</th>
                                <th>Tanggal</th>
                                <th>Waktu (WIB)</th>
                                <th>Peserta</th>
                                <th>Keperluan</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookings as $booking)
                                @php
                                    $badge = $booking->statusBadge();
                                @endphp
                                <tr>
                                    <td>
                                        <span class="fw-bold text-navy">{{ $booking->lab?->code ?? 'LAB' }}</span>
                                        <div class="small text-muted">{{ $booking->lab?->name ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $booking->user?->name ?? '-' }}</div>
                                        <div class="small text-muted">{{ $booking->user?->email ?? '-' }}</div>
                                    </td>
                                    <td class="text-nowrap">
                                        {{ $booking->booking_date?->format('d/m/Y') ?? '-' }}
                                    </td>
                                    <td class="text-nowrap">
                                        {{ $booking->formattedTimeRange() }}
                                    </td>
                                    <td class="text-nowrap">{{ $booking->participants }} orang</td>
                                    <td>
                                        <span title="{{ $booking->purpose }}">
                                            {{ \Illuminate\Support\Str::limit($booking->purpose, 45) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a
                                            href="{{ Route::has('admin.bookings.show') ? route('admin.bookings.show', $booking) : url('/admin/bookings/' . $booking->id) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Detail
                                        </a>

                                        @if ($booking->isPending())
                                            <form
                                                method="POST"
                                                action="{{ Route::has('admin.bookings.approve') ? route('admin.bookings.approve', $booking) : url('/admin/bookings/' . $booking->id . '/approve') }}"
                                                class="d-inline"
                                                onsubmit="return confirm('Setujui pengajuan booking #{{ $booking->id }}?');"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    Setujui
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
