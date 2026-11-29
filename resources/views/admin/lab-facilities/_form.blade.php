<div class="row g-3">
    <div class="col-md-6">
        <label for="lab_id" class="form-label fw-medium">Laboratorium <span class="text-danger">*</span></label>
        <select
            id="lab_id"
            name="lab_id"
            class="form-select @error('lab_id') is-invalid @enderror"
            required
        >
            <option value="">-- Pilih Laboratorium --</option>
            @foreach ($labs as $lab)
                <option value="{{ $lab->id }}" {{ (int) old('lab_id', $facility->lab_id) === $lab->id ? 'selected' : '' }}>
                    {{ $lab->code }} — {{ $lab->name }}
                </option>
            @endforeach
        </select>
        @error('lab_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="name" class="form-label fw-medium">Nama Fasilitas <span class="text-danger">*</span></label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $facility->name) }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="Contoh: Proyektor LCD"
            maxlength="255"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-2">
        <label for="quantity" class="form-label fw-medium">Jumlah <span class="text-danger">*</span></label>
        <input
            type="number"
            id="quantity"
            name="quantity"
            value="{{ old('quantity', $facility->quantity) }}"
            class="form-control @error('quantity') is-invalid @enderror"
            min="1"
            max="1000"
            required
        >
        @error('quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-medium">Keterangan (Opsional)</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="Spesifikasi singkat atau kondisi fasilitas..."
        >{{ old('description', $facility->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
