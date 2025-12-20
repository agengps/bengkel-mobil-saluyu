@extends('layouts.admin')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-pencil-square me-2 text-warning"></i>
                        Edit Layanan
                    </h5>
                    <small class="text-muted">
                        Perbarui informasi layanan bengkel
                    </small>
                </div>

                <div class="card-body pt-4">
                    <form method="POST"
                          action="{{ route('admin.services.update', $service) }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">

                            {{-- Nama Layanan --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Nama Layanan
                                </label>
                                <input type="text"
                                       name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $service->name) }}"
                                       placeholder="Service Mesin"
                                       required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Harga --}}
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Harga Mulai
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number"
                                           name="start_price"
                                           class="form-control @error('start_price') is-invalid @enderror"
                                           value="{{ old('start_price', $service->start_price) }}"
                                           min="0"
                                           required>
                                </div>

                                @error('start_price')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- Deskripsi --}}
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Deskripsi Layanan
                                </label>
                                <textarea name="description"
                                          class="form-control @error('description') is-invalid @enderror"
                                          rows="4"
                                          placeholder="Ganti oli&#10;Tune up mesin">{{ old('description', $service->description) }}</textarea>

                                <small class="text-muted">
                                    Pisahkan tiap item dengan enter
                                </small>

                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="is_active"
                                           value="1"
                                           id="isActive"
                                           {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="isActive">
                                        Aktifkan layanan
                                    </label>
                                </div>
                            </div>

                        </div>

                        {{-- Action --}}
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.services.index') }}"
                               class="btn btn-light">
                                Batal
                            </a>

                            <button class="btn btn-warning px-4">
                                <i class="bi bi-save me-1"></i>
                                Update Layanan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
