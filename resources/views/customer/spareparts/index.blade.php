@extends('layouts.customer')

@section('title', 'Katalog Sparepart')

@push('styles')
<style>
    .sparepart-card {
        border: 1px solid #eee;
        border-radius: 12px;
        overflow: hidden;
        transition: 0.3s;
        background: #fff;
    }

    .sparepart-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .sparepart-img {
        width: 100%;
        height: 160px;
        object-fit: cover;
    }

    .btn-wa {
        background: #25D366;
        color: #fff;
        border-radius: 6px;
        padding: 8px;
        text-decoration: none;
        display: block;
        text-align: center;
    }

    .btn-wa:hover {
        background: #20b954;
        color: #fff;
    }
</style>
@endpush

@section('content')

<div class="container my-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold text-danger">Katalog Sparepart</h2>
        <p class="text-muted">Pilih sparepart terbaik untuk kendaraan Anda</p>
    </div>

    <div class="row g-4">

        @forelse($spareparts as $sparepart)
            <div class="col-md-3 col-sm-6">

                <div class="sparepart-card h-100">

                    @if($sparepart->image)
                        <img src="{{ asset('storage/' . $sparepart->image) }}" class="sparepart-img">
                    @else
                        <img src="https://via.placeholder.com/300x160?text=No+Image" class="sparepart-img">
                    @endif

                    <div class="p-3 d-flex flex-column">

                        <h6 class="fw-bold mb-1">
                            {{ $sparepart->name }}
                        </h6>

                        <small class="text-muted mb-2">
                            {{ Str::limit($sparepart->deskripsi ?? 'Tidak ada deskripsi', 60) }}
                        </small>

                        <div class="fw-bold text-danger mb-1">
                            Rp {{ number_format($sparepart->harga, 0, ',', '.') }}
                        </div>

                        <small class="text-muted mb-3">
                            Stok: {{ $sparepart->stok ?? 'Tidak diketahui' }}
                        </small>

                        <a href="https://wa.me/{{ config('app.whatsapp_number') }}?text={{ urlencode(
                            'Halo Admin, saya ingin menanyakan sparepart:%0A' .
                            'Nama: ' . $sparepart->name . '%0A' .
                            'Harga: Rp ' . number_format($sparepart->harga, 0, ',', '.')
                        ) }}"
                           target="_blank" class="btn-wa mt-auto">
                            Pesan via WhatsApp
                        </a>

                    </div>

                </div>

            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-warning">
                    Sparepart belum tersedia.
                </div>
            </div>
        @endforelse

    </div>
    
    <div class="mt-4">
        {{ $spareparts->links() }}
    </div>

</div>

@endsection