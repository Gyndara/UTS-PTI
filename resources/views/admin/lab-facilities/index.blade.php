@extends('layouts.app')

@section('title', 'Kelola Fasilitas Laboratorium')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-navy mb-2">Manajemen Admin</span>
            <h1 class="h3 fw-bold text-navy mb-1">Kelola Fasilitas Laboratorium</h1>
            <p class="text-muted mb-0">Kelola daftar perangkat dan fasilitas untuk masing-masing laboratorium.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.labs.index') }}" class="btn btn-outline-secondary">Daftar Lab</a>
            <a href="{{ route('admin.lab-facilities.create', $selectedLabId ? ['lab_id' => $selectedLabId] : []) }}" class="btn btn-primary">
                + Tambah Fasilitas
            </a>
        </div>
    </div>

    <div class="card app-card bg-white mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.lab-facilities.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-4">
                    <select name="lab_id" class="form-select" aria-label="Filter berdasarkan laboratorium">
                        <option value="">-- Semua Laboratorium --</option>
                        @foreach ($labs as $lab)
                            <option value="{{ $lab->id }}" {{ $selectedLabId === $lab->id ? 'selected' : '' }}>
                                {{ $lab->code }} — {{ $lab->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Cari nama fasilitas..."
                        aria-label="Cari nama fasilitas"
                    >
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    @if ($selectedLabId || $search !== '')
                        <a href="{{ route('admin.lab-facilities.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card app-card bg-white">
        <div class="card-body p-0">
            @if ($facilities->isEmpty())
                <div class="p-5 text-center">
                    <h2 class="h5 fw-bold text-navy mb-2">Belum ada data fasilitas</h2>
                    <p class="text-muted small mb-3">
                        @if ($selectedLabId || $search !== '')
                            Tidak ada fasilitas yang sesuai dengan filter saat ini.
                        @else
                            Silakan tambahkan fasilitas laboratorium pertama.
                        @endif
                    </p>
                    <a href="{{ route('admin.lab-facilities.create', $selectedLabId ? ['lab_id' => $selectedLabId] : []) }}" class="btn btn-sm btn-primary">
                        + Tambah Fasilitas
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Laboratorium</th>
                                <th>Nama Fasilitas</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($facilities as $facility)
                                <tr>
                                    <td>
                                        <span class="fw-bold text-navy">{{ $facility->lab->code }}</span>
                                        <div class="small text-muted">{{ $facility->lab->name }}</div>
                                    </td>
                                    <td class="fw-medium">{{ $facility->name }}</td>
                                    <td>{{ $facility->quantity }} unit</td>
                                    <td class="text-muted">{{ $facility->description ?: '-' }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('admin.lab-facilities.show', $facility) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                        <a href="{{ route('admin.lab-facilities.edit', $facility) }}" class="btn btn-sm btn-outline-primary">Edit</a>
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
