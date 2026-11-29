@extends('layouts.app')

@section('title', 'Ajukan Booking Laboratorium')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold text-navy mb-1">Ajukan Booking Laboratorium</h1>
            <p class="text-muted small mb-0">
                Pilih laboratorium aktif, jadwal penggunaan (WIB), dan jumlah peserta sesuai kapasitas ruangan.
            </p>
        </div>

        <div class="d-flex gap-2">
            @if (Route::has('bookings.index'))
                <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-secondary">
                    &larr; Booking Saya
                </a>
            @endif
            @if (Route::has('labs.index'))
                <a href="{{ route('labs.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Katalog Lab
                </a>
            @endif
        </div>
    </div>

    @if ($labs->isEmpty())
        <div class="card app-card bg-white">
            <div class="card-body p-4 text-center">
                <h2 class="h5 fw-semibold text-navy mb-2">Belum Ada Laboratorium Aktif</h2>
                <p class="text-muted small mb-3">
                    Saat ini belum ada laboratorium berstatus aktif yang tersedia untuk pengajuan booking.
                </p>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="card app-card bg-white">
                    <div class="card-header bg-white py-3">
                        <h2 class="h5 fw-bold text-navy mb-0">Formulir Pengajuan Booking</h2>
                    </div>
                    <div class="card-body p-4">
                        <form
                            method="POST"
                            action="{{ Route::has('bookings.store') ? route('bookings.store') : url('/bookings') }}"
                            novalidate
                        >
                            @csrf

                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="lab_id" class="form-label fw-medium">
                                        Laboratorium <span class="text-danger">*</span>
                                    </label>
                                    <select
                                        id="lab_id"
                                        name="lab_id"
                                        class="form-select @error('lab_id') is-invalid @enderror"
                                        required
                                    >
                                        <option value="">-- Pilih Laboratorium Aktif --</option>
                                        @foreach ($labs as $lab)
                                            <option
                                                value="{{ $lab->id }}"
                                                data-code="{{ $lab->code }}"
                                                data-name="{{ $lab->name }}"
                                                data-location="{{ $lab->location }}"
                                                data-capacity="{{ $lab->capacity }}"
                                                {{ (string) old('lab_id', $selectedLabId) === (string) $lab->id ? 'selected' : '' }}
                                            >
                                                {{ $lab->code }} &mdash; {{ $lab->name }} (Kapasitas: {{ $lab->capacity }} peserta)
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('lab_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-4">
                                    <label for="booking_date" class="form-label fw-medium">
                                        Tanggal Penggunaan <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="date"
                                        id="booking_date"
                                        name="booking_date"
                                        value="{{ old('booking_date', now()->toDateString()) }}"
                                        min="{{ now()->toDateString() }}"
                                        class="form-control @error('booking_date') is-invalid @enderror"
                                        required
                                    >
                                    @error('booking_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-6 col-md-4">
                                    <label for="start_time" class="form-label fw-medium">
                                        Jam Mulai (WIB) <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="time"
                                        id="start_time"
                                        name="start_time"
                                        value="{{ old('start_time') }}"
                                        class="form-control @error('start_time') is-invalid @enderror"
                                        required
                                    >
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-6 col-md-4">
                                    <label for="end_time" class="form-label fw-medium">
                                        Jam Selesai (WIB) <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="time"
                                        id="end_time"
                                        name="end_time"
                                        value="{{ old('end_time') }}"
                                        class="form-control @error('end_time') is-invalid @enderror"
                                        required
                                    >
                                    @error('end_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-5">
                                    <label for="participants" class="form-label fw-medium">
                                        Jumlah Peserta <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="number"
                                        id="participants"
                                        name="participants"
                                        value="{{ old('participants') }}"
                                        min="1"
                                        placeholder="Contoh: 25"
                                        class="form-control @error('participants') is-invalid @enderror"
                                        required
                                    >
                                    <div id="participantsHelp" class="form-text">
                                        Minimal 1 peserta dan tidak melebihi kapasitas lab.
                                    </div>
                                    @error('participants')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="purpose" class="form-label fw-medium">
                                        Keperluan Penggunaan <span class="text-danger">*</span>
                                    </label>
                                    <textarea
                                        id="purpose"
                                        name="purpose"
                                        rows="3"
                                        maxlength="1000"
                                        placeholder="Contoh: Praktikum Pemrograman Web / Persiapan Lomba / Kegiatan Riset"
                                        class="form-control @error('purpose') is-invalid @enderror"
                                        required
                                    >{{ old('purpose') }}</textarea>
                                    @error('purpose')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4 d-flex flex-wrap gap-2">
                                <button type="submit" class="btn btn-primary">
                                    Kirim Pengajuan Booking
                                </button>
                                <a
                                    href="{{ Route::has('bookings.index') ? route('bookings.index') : route('dashboard') }}"
                                    class="btn btn-outline-secondary"
                                >
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card app-card bg-white mb-3">
                    <div class="card-header bg-white py-3">
                        <h2 class="h6 fw-bold text-navy mb-0">Informasi Laboratorium Terpilih</h2>
                    </div>
                    <div class="card-body p-4" id="selectedLabInfo">
                        <div class="text-muted small" id="labInfoPlaceholder">
                            Pilih laboratorium pada formulir untuk melihat lokasi dan kapasitas maksimal ruangan.
                        </div>
                        <div id="labInfoDetails" class="d-none">
                            <div class="rounded-3 p-3 text-center text-white mb-3" style="background: linear-gradient(135deg, #0f2942 0%, #19446e 100%);">
                                <div class="small text-uppercase opacity-75">Kode Ruangan</div>
                                <div class="h3 fw-bold mb-0" id="labInfoCode">-</div>
                            </div>
                            <div class="mb-2">
                                <div class="small text-muted">Nama Laboratorium</div>
                                <div class="fw-semibold text-navy" id="labInfoName">-</div>
                            </div>
                            <div class="mb-2">
                                <div class="small text-muted">Lokasi</div>
                                <div class="fw-medium" id="labInfoLocation">-</div>
                            </div>
                            <div>
                                <div class="small text-muted">Kapasitas Maksimal</div>
                                <div class="fw-semibold text-primary" id="labInfoCapacity">-</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card app-card bg-white">
                    <div class="card-body p-4 small text-muted">
                        <h3 class="h6 fw-bold text-navy mb-2">Ketentuan Pengajuan</h3>
                        <ul class="mb-0 ps-3">
                            <li class="mb-1">Pengajuan otomatis tercatat atas nama akun Anda (<strong>{{ auth()->user()->name }}</strong>).</li>
                            <li class="mb-1">Status awal setiap pengajuan adalah <span class="badge bg-warning text-dark">Menunggu</span> sampai ditinjau admin.</li>
                            <li class="mb-1">Tanggal penggunaan tidak boleh di masa lalu dan jam selesai harus lebih besar dari jam mulai.</li>
                            <li class="mb-1">Jadwal tidak boleh bertabrakan dengan booking berstatus <strong>Menunggu</strong> atau <strong>Disetujui</strong> pada lab yang sama.</li>
                            <li>Jumlah peserta wajib sesuai kapasitas laboratorium yang dipilih.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const labSelect = document.getElementById('lab_id');
        const participantsInput = document.getElementById('participants');
        const participantsHelp = document.getElementById('participantsHelp');
        const placeholder = document.getElementById('labInfoPlaceholder');
        const details = document.getElementById('labInfoDetails');

        if (!labSelect || !placeholder || !details) {
            return;
        }

        const labCode = document.getElementById('labInfoCode');
        const labName = document.getElementById('labInfoName');
        const labLocation = document.getElementById('labInfoLocation');
        const labCapacity = document.getElementById('labInfoCapacity');

        function updateLabPreview() {
            const selected = labSelect.options[labSelect.selectedIndex];
            if (!selected || !selected.value) {
                placeholder.classList.remove('d-none');
                details.classList.add('d-none');
                if (participantsInput) {
                    participantsInput.removeAttribute('max');
                }
                if (participantsHelp) {
                    participantsHelp.textContent = 'Minimal 1 peserta dan tidak melebihi kapasitas lab.';
                }
                return;
            }

            const capacity = selected.getAttribute('data-capacity') || '';
            labCode.textContent = selected.getAttribute('data-code') || '-';
            labName.textContent = selected.getAttribute('data-name') || '-';
            labLocation.textContent = selected.getAttribute('data-location') || '-';
            labCapacity.textContent = capacity ? capacity + ' peserta' : '-';

            placeholder.classList.add('d-none');
            details.classList.remove('d-none');

            if (participantsInput && capacity) {
                participantsInput.setAttribute('max', capacity);
            }
            if (participantsHelp && capacity) {
                participantsHelp.textContent = 'Maksimal ' + capacity + ' peserta untuk ' + labCode.textContent + '.';
            }
        }

        labSelect.addEventListener('change', updateLabPreview);
        updateLabPreview();
    });
</script>
@endpush
