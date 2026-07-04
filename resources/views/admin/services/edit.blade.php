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

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.services.update', $service) }}">

                        @csrf
                        @method('PUT')

                        <input type="hidden" name="is_active" value="0">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Nama Layanan
                                </label>

                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $service->name) }}" placeholder="Service Mesin" required>

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Harga Mulai
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">
                                        Rp
                                    </span>

                                    <input type="text" id="rupiah" name="start_price" class="form-control @error('start_price') is-invalid @enderror" value="{{ old('start_price', number_format($service->start_price, 0, ',', '.')) }}" placeholder="150.000" autocomplete="off" required>

                                </div>

                                @error('start_price')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Deskripsi Layanan
                                </label>

                                <textarea name="description" rows="5" class="form-control @error('description') is-invalid @enderror" placeholder="Tune up mesin&#10;Ganti oli&#10;Pembersihan throttle body">{{ old('description', $service->description) }}</textarea>

                                <small class="text-muted">
                                    Pisahkan tiap item dengan enter
                                </small>

                                @error('description')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch">

                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
                                           {{ old('is_active', $service->is_active) ? 'checked' : '' }}>

                                    <label class="form-check-label fw-semibold" for="isActive">
                                        Aktifkan layanan
                                    </label>

                                </div>
                            </div>

                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <a href="{{ route('admin.services.index') }}" class="btn btn-light px-4">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-warning px-4 fw-semibold">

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

<script>

    const rupiah = document.getElementById('rupiah');

    rupiah.addEventListener('keyup', function(e) {

        let angka = this.value.replace(/[^,\d]/g, '').toString();

        let split = angka.split(',');

        let sisa = split[0].length % 3;

        let rupiahFormat = split[0].substr(0, sisa);

        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {

            let separator = sisa ? '.' : '';

            rupiahFormat += separator + ribuan.join('.');

        }

        rupiahFormat = split[1] != undefined
            ? rupiahFormat + ',' + split[1]
            : rupiahFormat;

        this.value = rupiahFormat;

    });

</script>

@endsection