@extends('layouts.app')

@section('title', 'Kelola Laboratorium')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-navy mb-2">Manajemen Admin</span>
            <h1 class="h3 fw-bold text-navy mb-1">Kelola Data Laboratorium</h1>
            <p class="text-muted mb-0">Tambah, ubah, dan kelola status laboratorium komputer.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('labs.index') }}" class="btn btn-outline-secondary">Lihat Katalog Card</a>
            <a href="{{ route('admin.labs.create') }}" class="btn btn-primary">+ Tambah Laboratorium</a>
        </div>
    </div>

    <div class="card app-card bg-white mb-4">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.labs.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-6 col-lg-4">
                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Cari kode, nama, atau lokasi..."
                        aria-label="Cari laboratorium"
                    >
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('admin.labs.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card app-card bg-white">
        <div class="card-body p-0">
            @if ($labs->isEmpty())
                <div class="p-5 text-center">
                    <h2 class="h5 fw-bold text-navy mb-2">Belum ada data laboratorium</h2>
                    <p class="text-muted small mb-3">
                        @if ($search !== '')
                            Tidak ada laboratorium yang sesuai dengan kata kunci "{{ $search }}".
                        @else
                            Silakan tambahkan laboratorium pertama melalui tombol di bawah.
                        @endif
                    </p>
                    <a href="{{ route('admin.labs.create') }}" class="btn btn-sm btn-primary">+ Tambah Laboratorium</a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Laboratorium</th>
                                <th>Lokasi</th>
                                <th>Kapasitas</th>
                                @if ($hasFacilitiesTable)
                                    <th>Fasilitas</th>
                                @endif
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($labs as $lab)
                                <tr>
                                    <td>
                                        <span class="fw-bold text-navy">{{ $lab->code }}</span>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $lab->name }}</div>
                                        @if ($lab->description)
                                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit($lab->description, 60) }}</div>
                                        @endif
                                    </td>
                                    <td>{{ $lab->location }}</td>
                                    <td>{{ $lab->capacity }} peserta</td>
                                    @if ($hasFacilitiesTable)
                                        <td>{{ $lab->facilities_count }} jenis</td>
                                    @endif
                                    <td>
                                        <span class="badge {{ $lab->is_active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $lab->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('admin.labs.show', $lab) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                        <a href="{{ route('admin.labs.edit', $lab) }}" class="btn btn-sm btn-outline-primary">Edit</a>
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
