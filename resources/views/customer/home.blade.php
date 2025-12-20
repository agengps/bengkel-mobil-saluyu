@extends('layouts.customer')

@section('content')

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="hero-overlay">
        <div class="container text-center text-white">
            <h1 class="fw-bold">Selamat Datang Di Bengkel Mobil Saluyu</h1>
            <p class="mt-3">
                Pusat servis mobil profesional dan berkualitas di Cikarang.<br>
                Mesin, kaki-kaki, AC, hingga sparepart.
            </p>

            <a href="#booking-form" class="btn btn-danger btn-lg mt-3">
                BOOKING SEKARANG
            </a>
        </div>
    </div>
</section>

<!-- ================= LAYANAN ================= -->
<!-- <section class="container my-5">
    <h2 class="text-center fw-bold mb-4">Layanan Kami</h2>

    <div class="row g-4">

        @php
            $layanan = [
                ['Service Mesin','Ganti oli<br>Service radiator<br>Tune up mesin<br>Overhaul ringan'],
                ['Service AC','AC tidak dingin<br>Isi freon<br>Ganti filter AC<br>Perbaikan kompresor'],
                ['Kaki-kaki & Suspensi','Shockbreaker<br>Rem mobil<br>Tie rod & ball joint<br>Spooring & balancing'],
                ['Kelistrikan','Aki & pengisian<br>Lampu mobil<br>Starter bermasalah<br>Sistem kelistrikan'],
            ];
        @endphp

        @foreach($layanan as $item)
        <div class="col-md-3">
            <div class="card h-100 text-center shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold">{{ $item[0] }}</h5>
                    <p class="text-muted">{!! $item[1] !!}</p>

                    <a href="{{ route('customer.services') }}"
                       class="btn btn-danger btn-sm mt-2">
                        Booking Sekarang
                    </a>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</section> -->

<!-- ================= LAYANAN ================= -->
<section class="container my-5">
    <h2 class="text-center fw-bold mb-4">Layanan Kami</h2>

    <div class="row g-4">

        @forelse($services as $service)
        <div class="col-md-3">
            <div class="card h-100 text-center shadow-sm">
                <div class="card-body d-flex flex-column">

                    <h5 class="fw-bold">
                        {{ $service->name }}
                    </h5>

                    <p class="text-muted flex-grow-1">
                        @foreach(explode("\n", $service->description ?? '') as $item)
                            @if(trim($item) !== '')
                                {{ $item }}<br>
                            @endif
                        @endforeach
                    </p>

                    <p class="fw-semibold mb-2">
                        Mulai Rp {{ number_format($service->start_price, 0, ',', '.') }}
                    </p>

                    {{-- Scroll ke form booking + auto pilih layanan --}}
                    <a href="#booking-form"
                       onclick="document.getElementById('service_id').value='{{ $service->id }}'"
                       class="btn btn-danger btn-sm mt-auto">
                        Booking Sekarang
                    </a>

                </div>
            </div>
        </div>
        @empty
            <div class="col">
                <p class="text-center text-muted">
                    Belum ada layanan tersedia
                </p>
            </div>
        @endforelse

    </div>
</section>


<!-- ================= FORM BOOKING ================= -->
<section id="booking-form" class="container my-5">
    <div class="row align-items-center">

        <!-- KIRI -->
        <div class="col-md-6 mb-4">
            <h2 class="fw-bold mb-3">Form Booking Layanan</h2>
            <p class="text-muted">
                Silakan isi formulir berikut untuk melakukan booking servis kendaraan Anda.
                Tim Bengkel Mobil Saluyu akan segera memproses permintaan Anda.
            </p>
        </div>

        <!-- KANAN (FORM DIPERKECIL) -->
        <div class="col-md-5 offset-md-1">
            <div class="card border-0 shadow rounded-4" style="background:#e63946">
                <div class="card-body p-3 p-lg-4">

                    <h5 class="text-white fw-bold text-center mb-3">
                        Booking Service
                    </h5>

                     <form action="{{ route('customer.booking.store') }}" method="POST">
                        @csrf 

                        <div class="mb-2">
                            <label class="text-white small">Nama Kendaraan *</label>
                            <input type="text" name="vehicle_name"
                                   class="form-control form-control-sm"
                                   placeholder="Toyota Avanza" required>
                        </div>

                        <div class="mb-2">
                            <label class="text-white small">Nomor Kontak *</label>
                            <input type="text" name="phone_number"
                                   class="form-control form-control-sm"
                                   placeholder="0832XXXXX" required>
                        </div>

                        <div class="mb-2">
                            <label class="text-white small">Plat Nomor *</label>
                            <input type="text" name="plate_number"
                                   class="form-control form-control-sm"
                                   placeholder="B 1234 ABC" required>
                        </div>

                        <div class="mb-2">
                            <label class="text-white small">Jenis Layanan *</label>
                            <select name="service_id"
                                    class="form-select form-select-sm" required>
                                <option value="">-- Pilih Layanan --</option>

                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">
                                        {{ $service->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-2">
                            <label class="text-white small">Tanggal Booking *</label>
                            <input type="date" name="booking_date"
                                   class="form-control form-control-sm" required>
                        </div>

                        <div class="mb-3">
                            <label class="text-white small">Keluhan</label>
                            <textarea name="complaint"
                                      class="form-control form-control-sm"
                                      rows="2"
                                      placeholder="Tuliskan keluhan kendaraan..."></textarea>
                        </div>

                        <div class="d-grid">
                            <button class="btn btn-warning btn-sm fw-bold">
                                KIRIM BOOKING
                            </button>
                        </div>

                </div>
            </div>
        </div>

    </div>
</section>

<!-- ================= KATALOG SPAREPART ================= -->
<section class="container my-5">
    <h2 class="text-center fw-bold mb-4">
        Katalog Sparepart
    </h2>

    <p class="text-center text-muted mb-5">
        Sparepart berkualitas dan bergaransi untuk kendaraan Anda
    </p>

    <div class="row g-4">

        @forelse($spareparts as $item)
        <div class="col-6 col-md-3">
            <div class="card h-100 shadow-sm border-0">

                {{-- Gambar --}}
                <img src="{{ $item->image
                        ? asset('storage/'.$item->image)
                        : asset('img/no-image.png') }}"
                     class="card-img-top p-3"
                     style="height:180px; object-fit:contain">

                <div class="card-body text-center">

                    {{-- Nama --}}
                    <h6 class="fw-bold mb-1">
                        {{ $item->name }}
                    </h6>

                    {{-- Stok --}}
                    @if ($item->stock > 0)
                        <span class="badge bg-success mb-2">
                            Stok: {{ $item->stock }}
                        </span>
                    @else
                        <span class="badge bg-danger mb-2">
                            Stok Habis
                        </span>
                    @endif

                    {{-- Harga --}}
                    <p class="fw-bold text-danger mb-3">
                        Rp {{ number_format($item->price, 0, ',', '.') }}
                    </p>

                    {{-- Tombol BELI --}}
                    @if ($item->stock > 0)
                        <a href="https://wa.me/{{ config('app.admin_wa') }}
?text={{ urlencode(
    'Halo Admin Bengkel Saluyu,%0A'
    .'Saya ingin membeli sparepart:%0A'
    .'Nama: '.$item->name.'%0A'
    .'Harga: Rp '.number_format($item->price,0,',','.')
) }}"
                           target="_blank"
                           class="btn btn-success btn-sm w-100">
                            BELI
                        </a>
                    @else
                        <button class="btn btn-secondary btn-sm w-100" disabled>
                            STOK HABIS
                        </button>
                    @endif

                </div>
            </div>
        </div>
        @empty
        <div class="col">
            <p class="text-center text-muted">
                Sparepart belum tersedia
            </p>
        </div>
        @endforelse

    </div>
</section>


@endsection
