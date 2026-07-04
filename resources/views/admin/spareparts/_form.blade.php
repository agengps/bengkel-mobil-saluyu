<div class="mb-3">
    <label class="form-label fw-semibold">
        Nama Sparepart <span class="text-danger">*</span>
    </label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $sparepart->name ?? '') }}" required>

    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Deskripsi</label>
    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $sparepart->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">

    <div class="col-md-4 mb-3">
        <label class="form-label fw-semibold">
            Harga (Rp) <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input type="text" id="price" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', isset($sparepart) ? number_format($sparepart->price,0,',','.') : '') }}" autocomplete="off" required>
        </div>

        @error('price')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label fw-semibold">
            Stok <span class="text-danger">*</span>
        </label>
        <input type="number" name="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $sparepart->stock ?? 0) }}" min="0" required>

        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label fw-semibold">Status</label>

        <input type="hidden" name="is_active" value="0">

        <div class="form-check mt-2">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
                   {{ old('is_active', $sparepart->is_active ?? 1) ? 'checked' : '' }}>
            <label class="form-check-label" for="isActive">
                Aktif
            </label>
        </div>
    </div>

</div>

<div class="mb-4">
    <label class="form-label fw-semibold">Gambar Sparepart</label>

    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">

    <small class="text-muted">
        Format: JPG, PNG | Max: 2MB
    </small>

    @error('image')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if (!empty($sparepart) && $sparepart->image)
        <div class="mt-3">
            <img src="{{ asset('storage/' . $sparepart->image) }}" alt="gambar" width="120" class="rounded shadow-sm">
        </div>
    @endif
</div>

</div>