{{-- Nama Sparepart --}}
<div class="mb-3">
    <label class="form-label fw-semibold">
        Nama Sparepart <span class="text-danger">*</span>
    </label>
    <input type="text"
           name="name"
           class="form-control"
           value="{{ old('name', $sparepart->name ?? '') }}"
           required>
</div>

{{-- Deskripsi --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Deskripsi</label>
    <textarea name="description"
              rows="3"
              class="form-control">{{ old('description', $sparepart->description ?? '') }}</textarea>
</div>

<div class="row">

    {{-- Harga --}}
    <div class="col-md-4 mb-3">
        <label class="form-label fw-semibold">
            Harga (Rp) <span class="text-danger">*</span>
        </label>
        <input type="number"
               name="price"
               class="form-control"
               value="{{ old('price', $sparepart->price ?? '') }}"
               min="0"
               required>
    </div>

    {{-- Stok --}}
    <div class="col-md-4 mb-3">
        <label class="form-label fw-semibold">
            Stok <span class="text-danger">*</span>
        </label>
        <input type="number"
               name="stock"
               class="form-control"
               value="{{ old('stock', $sparepart->stock ?? 0) }}"
               min="0"
               required>
    </div>

    {{-- Status --}}
    <div class="col-md-4 mb-3">
        <label class="form-label fw-semibold">Status</label>

        <input type="hidden" name="is_active" value="0">

        <div class="form-check mt-2">
            <input class="form-check-input"
                   type="checkbox"
                   name="is_active"
                   value="1"
                   {{ old('is_active', $sparepart->is_active ?? 1) ? 'checked' : '' }}>
            <label class="form-check-label">
                Aktif
            </label>
        </div>
    </div>
</div>

{{-- Upload Gambar --}}
<div class="mb-4">
    <label class="form-label fw-semibold">Gambar Sparepart</label>
    <input type="file"
           name="image"
           class="form-control"
           accept="image/*">
    <small class="text-muted">
        Format: JPG, PNG | Max: 2MB
    </small>
</div>

{{-- Tombol --}}
<div class="text-end">
    <button type="submit" class="btn btn-success px-4">
        Simpan
    </button>
    <a href="{{ route('admin.spareparts.index') }}"
       class="btn btn-outline-secondary ms-2">
        Batal
    </a>
</div>
