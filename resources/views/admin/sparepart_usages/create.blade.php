@extends('layouts.admin')

@section('title', 'Tambah Penggunaan Sparepart')

@section('content')
<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-4">Tambah Penggunaan Sparepart</h5>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.sparepart_usages.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Booking Servis (Selesai)</label>
                    <select name="booking_id" class="form-select @error('booking_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Booking Selesai --</option>

                        @foreach($bookings as $booking)
                            <option value="{{ $booking->id }}"
                                {{ old('booking_id') == $booking->id ? 'selected' : '' }}>
                                {{ $booking->user->name ?? '-' }}
                                | {{ $booking->vehicle_name ?? '-' }}
                                | {{ $booking->plate_number ?? '-' }}
                            </option>
                        @endforeach
                    </select>

                    @error('booking_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Sparepart</label>
                    <select name="sparepart_id" id="sparepartSelect" class="form-select @error('sparepart_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Sparepart --</option>

                        @foreach($spareparts as $sparepart)
                            <option value="{{ $sparepart->id }}"
                                data-stock="{{ $sparepart->stock }}"
                                {{ old('sparepart_id') == $sparepart->id ? 'selected' : '' }}>
                                {{ $sparepart->name }} (Stok: {{ $sparepart->stock }})
                            </option>
                        @endforeach
                    </select>

                    @error('sparepart_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah Digunakan</label>
                    <input type="number" name="qty" id="qtyInput" class="form-control @error('qty') is-invalid @enderror" value="{{ old('qty') }}" min="1" required>

                    <small class="text-muted" id="stockInfo"></small>

                    @error('qty')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan (Opsional)</label>
                    <textarea name="note" class="form-control @error('note') is-invalid @enderror" rows="3">{{ old('note') }}</textarea>

                    @error('note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>

                    <a href="{{ route('admin.sparepart_usages.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
    const sparepartSelect = document.getElementById('sparepartSelect');
    const qtyInput = document.getElementById('qtyInput');
    const stockInfo = document.getElementById('stockInfo');

    sparepartSelect.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const stock = selected.getAttribute('data-stock');

        if (stock) {
            stockInfo.innerText = "Stok tersedia: " + stock;
            qtyInput.max = stock;
        } else {
            stockInfo.innerText = "";
            qtyInput.removeAttribute('max');
        }
    });
</script>

@endsection