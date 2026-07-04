@extends('layouts.customer')

@section('title', 'Layanan')

@push('styles')
<style>
    .service-card {
        border: 1px solid #eee;
        border-radius: 12px;
        transition: 0.3s;
        background: #fff;
        height: 100%;
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .service-price {
        font-weight: bold;
        color: #dc3545;
        font-size: 18px;
    }
</style>
@endpush

@section('content')

<div class="container my-5">

    <div class="text-center mb-4">
        <h2 class="fw-bold text-danger">Layanan Bengkel</h2>
        <p class="text-muted">Pilih layanan terbaik untuk kendaraan Anda</p>
    </div>

   
    <div class="row g-4">

        @forelse($services as $service)
            <div class="col-md-4">

                <div class="card service-card p-3 d-flex flex-column">

                    <h5 class="fw-bold mb-2">
                        {{ $service->name }}
                    </h5>

                    <p class="text-muted small mb-3">
                        {{ \Illuminate\Support\Str::limit($service->description, 100) }}
                    </p>

                    <div class="service-price mb-3">
                        Rp {{ number_format($service->start_price ?? 0, 0, ',', '.') }}
                    </div>

                    @auth
                        <a href="{{ route('customer.booking.create', $service->id) }}" class="btn btn-danger mt-auto">
                            Booking Sekarang
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-warning mt-auto">
                            Login untuk Booking
                        </a>
                    @endauth

                </div>

            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-warning">
                    Layanan belum tersedia
                </div>
            </div>
        @endforelse

    </div>

    

</div>

@endsection