@extends('layouts.admin')

@section('title', 'Edit Sparepart')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col">
            <h4 class="fw-bold">Edit Sparepart</h4>
        </div>
        <div class="col text-end">
            <a href="{{ route('admin.spareparts.index') }}" class="btn btn-secondary">
                 Kembali
            </a>
        </div>
    </div>

    {{-- Alert Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.spareparts.update', $sparepart->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                @include('admin.spareparts._form', ['sparepart' => $sparepart])

                {{-- Nama Sparepart --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Sparepart <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $sparepart->name) }}"
                           required>
                </div>

                {{-- Deskripsi --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description"
                              rows="3"
                              class="form-control">{{ old('description', $sparepart->description) }}</textarea>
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
                               value="{{ old('price', $sparepart->price) }}"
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
                               value="{{ old('stock', $sparepart->stock) }}"
                               min="0"
                               required>
                    </div>

                    {{-- Status --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Status</label>

                        {{-- hidden supaya tetap terkirim --}}
                        <input type="hidden" name="is_active" value="0">

                        <div class="form-check mt-2">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_active"
                                   value="1"
                                   {{ old('is_active', $sparepart->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Aktif
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Gambar Lama --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Saat Ini</label><br>

                    @if ($sparepart->image)
                        <img src="{{ asset('storage/'.$sparepart->image) }}"
                             class="img-thumbnail mb-2"
                             style="max-height: 200px;">
                    @else
                        <p class="text-muted">Tidak ada gambar</p>
                    @endif
                </div>

                {{-- Upload Gambar Baru --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Ganti Gambar (Opsional)
                    </label>
                    <input type="file"
                           name="image"
                           class="form-control"
                           accept="image/*">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar
                    </small>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4">
                        Update
                    </button>
                    <a href="{{ route('admin.spareparts.index') }}"
                       class="btn btn-outline-secondary ms-2">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
