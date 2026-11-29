<div class="row g-3">
    <div class="col-md-4">
        <label for="code" class="form-label fw-medium">Kode Laboratorium <span class="text-danger">*</span></label>
        <input
            type="text"
            id="code"
            name="code"
            value="{{ old('code', $lab->code) }}"
            class="form-control @error('code') is-invalid @enderror"
            placeholder="Contoh: LAB.1"
            maxlength="30"
            required
        >
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="name" class="form-label fw-medium">Nama Laboratorium <span class="text-danger">*</span></label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $lab->name) }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="Contoh: Laboratorium Komputer 1"
            maxlength="255"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="location" class="form-label fw-medium">Lokasi / Gedung / Lantai <span class="text-danger">*</span></label>
        <input
            type="text"
            id="location"
            name="location"
            value="{{ old('location', $lab->location) }}"
            class="form-control @error('location') is-invalid @enderror"
            placeholder="Contoh: Gedung Dago, Lantai 3"
            maxlength="255"
            required
        >
        @error('location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="capacity" class="form-label fw-medium">Kapasitas (Peserta) <span class="text-danger">*</span></label>
        <input
            type="number"
            id="capacity"
            name="capacity"
            value="{{ old('capacity', $lab->capacity) }}"
            class="form-control @error('capacity') is-invalid @enderror"
            min="1"
            max="500"
            placeholder="Contoh: 40"
            required
        >
        @error('capacity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-medium">Deskripsi (Opsional)</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="Jelaskan kegunaan atau catatan ruangan laboratorium..."
        >{{ old('description', $lab->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <div class="form-check form-switch">
            <input
                class="form-check-input"
                type="checkbox"
                role="switch"
                id="is_active"
                name="is_active"
                value="1"
                {{ old('is_active', $lab->is_active) ? 'checked' : '' }}
            >
            <label class="form-check-label fw-medium" for="is_active">
                Status Aktif (tampilkan kepada mahasiswa dan izinkan booking)
            </label>
        </div>
    </div>
</div>
