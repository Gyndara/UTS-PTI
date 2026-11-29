@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $statusBadges = [
            'menunggu' => ['class' => 'bg-warning text-dark', 'label' => 'Menunggu'],
            'disetujui' => ['class' => 'bg-success', 'label' => 'Disetujui'],
            'ditolak' => ['class' => 'bg-danger', 'label' => 'Ditolak'],
            'dibatalkan' => ['class' => 'bg-secondary', 'label' => 'Dibatalkan'],
        ];
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge {{ $roleView === 'admin' ? 'bg-navy' : 'bg-primary' }} mb-2 text-uppercase">
                Dashboard {{ $roleView }}
            </span>
            <h1 class="h3 fw-bold text-navy mb-1">Halo, {{ $user->name }}</h1>
            <p class="text-muted mb-0">
                @if ($roleView === 'admin')
                    Ringkasan data laboratorium, fasilitas, dan pengajuan booking dari database.
                @else
                    Pantau status pengajuan booking laboratorium komputer Anda di sini.
                @endif
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            @if ($roleView === 'admin')
                @if (Route::has('admin.labs.index'))
                    <a href="{{ route('admin.labs.index') }}" class="btn btn-primary">Kelola Lab</a>
                @else
                    <button type="button" class="btn btn-outline-primary" disabled title="Tersedia pada Tahap 1D">Kelola Lab</button>
                @endif

                @if (Route::has('admin.lab-facilities.index'))
                    <a href="{{ route('admin.lab-facilities.index') }}" class="btn btn-outline-primary">Kelola Fasilitas</a>
                @else
                    <button type="button" class="btn btn-outline-secondary" disabled title="Tersedia pada Tahap 1E">Kelola Fasilitas</button>
                @endif

                @if (Route::has('admin.bookings.index'))
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-dark">Kelola Booking</a>
                @else
                    <button type="button" class="btn btn-outline-secondary" disabled title="Tersedia setelah integrasi Booking">Kelola Booking</button>
                @endif
            @else
                @if (Route::has('labs.index'))
                    <a href="{{ route('labs.index') }}" class="btn btn-outline-primary">Lihat Daftar Lab</a>
                @else
                    <button type="button" class="btn btn-outline-primary" disabled title="Tersedia pada Tahap 1C">Lihat Daftar Lab</button>
                @endif

                @if (Route::has('bookings.create'))
                    <a href="{{ route('bookings.create') }}" class="btn btn-primary">Ajukan Booking</a>
                @else
                    <button type="button" class="btn btn-primary" disabled title="Tersedia setelah integrasi Booking">Ajukan Booking</button>
                @endif

                @if (Route::has('bookings.index'))
                    <a href="{{ route('bookings.index') }}" class="btn btn-outline-secondary">Booking Saya</a>
                @endif
            @endif
        </div>
    </div>

    @if ($roleView === 'admin')
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card stat-card-navy bg-white h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-1">Total Laboratorium</div>
                        <div class="h2 fw-bold text-navy mb-0">{{ $stats['totalLabs'] }}</div>
                        @if (! $tablesReady['labs'])
                            <div class="text-muted small mt-1">Tabel lab belum dimigrasi</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card bg-white h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-1">Total Fasilitas</div>
                        <div class="h2 fw-bold text-primary mb-0">{{ $stats['totalFacilities'] }}</div>
                        @if (! $tablesReady['lab_facilities'])
                            <div class="text-muted small mt-1">Tabel fasilitas belum dimigrasi</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card stat-card-navy bg-white h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-1">Total Booking</div>
                        <div class="h2 fw-bold text-navy mb-0">{{ $stats['totalBookings'] }}</div>
                        @if (! $tablesReady['bookings'])
                            <div class="text-muted small mt-1">Modul booking belum diintegrasikan</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card stat-card stat-card-warning bg-white h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-1">Booking Menunggu</div>
                        <div class="h2 fw-bold text-warning mb-0">{{ $stats['pendingBookings'] }}</div>
                        <div class="text-muted small mt-1">Mahasiswa terdaftar: {{ $stats['totalMahasiswa'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="card stat-card stat-card-navy bg-white h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-1">Total Booking Saya</div>
                        <div class="h2 fw-bold text-navy mb-0">{{ $stats['totalBookings'] }}</div>
                        @if (! $tablesReady['bookings'])
                            <div class="text-muted small mt-1">Modul booking belum diintegrasikan</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card stat-card stat-card-warning bg-white h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-1">Menunggu Persetujuan</div>
                        <div class="h2 fw-bold text-warning mb-0">{{ $stats['pendingBookings'] }}</div>
                        <div class="text-muted small mt-1">Pengajuan yang sedang diproses</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card stat-card stat-card-success bg-white h-100">
                    <div class="card-body">
                        <div class="text-muted small mb-1">Booking Disetujui</div>
                        <div class="h2 fw-bold text-success mb-0">{{ $stats['approvedBookings'] }}</div>
                        <div class="text-muted small mt-1">Lab aktif tersedia: {{ $stats['activeLabs'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card app-card bg-white">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h5 fw-bold text-navy mb-0">
                    {{ $roleView === 'admin' ? 'Booking Terbaru' : 'Booking Terbaru Saya' }}
                </h2>
            </div>
            @if ($roleView === 'admin' && Route::has('admin.bookings.index'))
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Booking</a>
            @elseif ($roleView === 'mahasiswa' && Route::has('bookings.index'))
                <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Booking Saya</a>
            @endif
        </div>

        <div class="card-body p-0">
            @if ($recentBookings->isEmpty())
                <div class="p-4 p-md-5 text-center">
                    <h3 class="h6 fw-semibold text-navy mb-1">Belum ada data booking</h3>
                    <p class="text-muted small mb-3">
                        @if (! $tablesReady['bookings'])
                            Data booking akan tampil otomatis setelah modul booking terpasang dan terintegrasi.
                        @elseif ($roleView === 'admin')
                            Belum ada pengajuan booking laboratorium dari mahasiswa.
                        @else
                            Anda belum memiliki riwayat pemesanan laboratorium.
                        @endif
                    </p>
                    @if ($roleView === 'mahasiswa' && Route::has('labs.index'))
                        <a href="{{ route('labs.index') }}" class="btn btn-sm btn-primary">Jelajahi Laboratorium</a>
                    @endif
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Laboratorium</th>
                                @if ($roleView === 'admin')
                                    <th>Mahasiswa</th>
                                @endif
                                <th>Tanggal</th>
                                <th>Waktu (WIB)</th>
                                <th>Keperluan</th>
                                <th>Peserta</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentBookings as $booking)
                                @php
                                    $badge = $statusBadges[$booking->status] ?? ['class' => 'bg-secondary', 'label' => ucfirst($booking->status)];
                                @endphp
                                <tr>
                                    <td>
                                        <span class="fw-bold text-navy">{{ $booking->lab_code }}</span>
                                        <div class="small text-muted">{{ $booking->lab_name }}</div>
                                    </td>
                                    @if ($roleView === 'admin')
                                        <td>{{ $booking->user_name }}</td>
                                    @endif
                                    <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') }}</td>
                                    <td>{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($booking->purpose, 40) }}</td>
                                    <td>{{ $booking->participants }} orang</td>
                                    <td>
                                        <span class="badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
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
