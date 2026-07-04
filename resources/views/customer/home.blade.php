@extends('layouts.customer')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<section class="hero-section">

    <div class="hero-overlay">

        <div class="container text-center text-white hero-content">

            <h1 class="fw-bold display-4">
                Selamat Datang Di Bengkel Mobil Saluyu
            </h1>

            <p class="mt-3 fs-5">
                Pusat servis mobil profesional dan berkualitas di Cikarang.<br>
                Mesin, kaki-kaki, AC, hingga sparepart terbaik.
            </p>

            <a href="#booking-form" class="btn btn-danger btn-lg px-4 mt-3 rounded-3">

                BOOKING SEKARANG

            </a>

        </div>

    </div>

</section>

<section id="layanan" class="container py-5">

    <div class="text-center mb-5">

        <h2 class="fw-bold">
            Layanan Kami
        </h2>

        <p class="text-muted">
            Pilihan layanan terbaik untuk kendaraan Anda
        </p>

    </div>

    <div class="row g-4">

        @forelse($services as $service)

        <div class="col-lg-3 col-md-6">

            <div class="card border-0 shadow-sm rounded-4 h-100 layanan-card">

                <div class="card-body text-center d-flex flex-column p-4">

                    <h5 class="fw-bold mb-3">
                        {{ $service->name }}
                    </h5>

                    <p class="text-muted flex-grow-1">

                        @foreach(explode("\n", $service->description ?? '') as $item)

                            @if(trim($item) !== '')
                                {{ $item }} <br>
                            @endif

                        @endforeach

                    </p>

                    <h5 class="text-danger fw-bold mb-4">
                        Rp {{ number_format($service->start_price,0,',','.') }}
                    </h5>

                    <a href="#booking-form" onclick="selectService('{{ $service->id }}')" class="btn btn-danger rounded-3">

                        Pesan Sekarang

                    </a>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12 text-center text-muted">

            Belum ada layanan tersedia

        </div>

        @endforelse

    </div>

</section>

<section id="booking-form" class="booking-section py-5">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6 mb-4">

                <h2 class="fw-bold mb-3">
                    Form Booking Layanan
                </h2>

                <p class="text-muted fs-5">
                    Silakan isi formulir berikut untuk melakukan booking servis kendaraan Anda.
                </p>

            </div>

            <div class="col-lg-5 offset-lg-1">

                <div class="card border-0 shadow-lg rounded-4">

                    <div class="card-body p-4 bg-danger rounded-4">

                        <h4 class="text-white text-center fw-bold mb-4">
                            Booking Service
                        </h4>

                        <form action="{{ route('customer.booking.store') }}" method="POST" id="bookingForm">

                            @csrf

                            <div class="mb-3">

                                <label class="text-white mb-1">
                                    Nama Kendaraan *
                                </label>

                                <input type="text" name="vehicle_name" class="form-control" placeholder="Toyota Avanza" required>

                            </div>

                            <div class="mb-3">

                                <label class="text-white mb-1">
                                    Nomor Kontak *
                                </label>

                                <input type="text" name="phone_number" class="form-control" placeholder="08xxxxxxxxxx" required>

                            </div>

                            <div class="mb-3">

                                <label class="text-white mb-1">
                                    Plat Nomor *
                                </label>

                                <input type="text" name="plate_number" class="form-control" placeholder="B 1234 ABC" required>

                            </div>

                            <div class="mb-3">

                                <label class="text-white mb-1">
                                    Jenis Layanan *
                                </label>

                                <select name="service_id" id="service_id" class="form-select" required>

                                    <option value="">
                                        -- Pilih Layanan --
                                    </option>

                                    @foreach($services as $service)

                                    <option value="{{ $service->id }}">
                                        {{ $service->name }}
                                    </option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="text-white mb-1">
                                    Tanggal Booking *
                                </label>

                                <input type="date" name="booking_date" class="form-control" min="{{ now()->addDay()->format('Y-m-d') }}" required>

                            </div>

                            <div class="mb-3">

                                <label class="text-white mb-1">
                                    Alamat *
                                </label>

                                <input type="text" name="address" class="form-control" placeholder="Jl. XXXXX" required>

                            </div>

                            <div class="mb-3">

                                <label class="text-white mb-1">
                                    Keluhan *
                                </label>

                                <textarea name="complaint" rows="3" class="form-control" placeholder="Radiator bocor" required></textarea>

                            </div>

                            @auth

                            <button type="button" id="btnBooking"  class="btn btn-warning fw-bold w-100 py-2 rounded-3">

                                KIRIM BOOKING

                            </button>

                            @else

                            <button type="button" class="btn btn-secondary w-100 py-2" disabled>

                                Silakan Login Terlebih Dahulu

                            </button>

                            @endauth

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<section id="katalog" class="py-5 katalog-section">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold katalog-title">
                Katalog Sparepart
            </h2>

            <p class="text-muted katalog-subtitle">
                Sparepart berkualitas dan bergaransi untuk kendaraan Anda
            </p>

        </div>

        <div class="row g-4">

            @forelse($spareparts as $item)

            <div class="col-lg-3 col-md-6 col-sm-6">

                <div class="card katalog-card border-0 shadow-sm h-100 rounded-4">

                    <div class="katalog-image-wrapper">

                        <img
                            src="{{ $item->image 
                                ? asset('storage/' . $item->image) 
                                : asset('img/no-image.png') }}"
                            alt="{{ $item->name }}"
                            class="katalog-img">

                    </div>

                    <div class="card-body d-flex flex-column text-center p-4">

                        <h5 class="fw-bold katalog-name mb-2">
                            {{ $item->name }}
                        </h5>

                        @if($item->stock > 0)

                            <div class="stok-badge tersedia mb-3">

                                <i class="bi bi-check-circle-fill me-1"></i>
                                Stok {{ $item->stock }}

                            </div>

                        @else

                            <div class="stok-badge habis mb-3">

                                <i class="bi bi-x-circle-fill me-1"></i>
                                Stok Habis

                            </div>

                        @endif

                        <h4 class="harga-sparepart mb-4">
                            Rp {{ number_format($item->price,0,',','.') }}
                        </h4>

                        @if($item->stock > 0)

                            <a href="https://wa.me/{{ config('app.admin_wa') }}?text={{ urlencode(
                                'Halo Admin Bengkel Saluyu,' . "\n\n" .
                                'Saya ingin membeli sparepart:' . "\n" .
                                'Nama Sparepart: ' . $item->name . "\n" .
                                'Harga: Rp ' . number_format($item->price,0,',','.')
                            ) }}"
                               target="_blank" class="btn btn-danger katalog-btn mt-auto">

                                <i class="bi bi-cart-fill me-1"></i>
                                Beli Sekarang

                            </a>

                        @else

                            <button class="btn btn-secondary katalog-btn mt-auto" disabled>

                                Tidak Tersedia

                            </button>

                        @endif

                    </div>

                </div>

            </div>

            @empty

            <div class="col-12">

                <div class="alert alert-light shadow-sm rounded-4 text-center">

                    Sparepart belum tersedia

                </div>

            </div>

            @endforelse

        </div>

    </div>

</section>

<section id="kontak" class="py-5 bg-light">
        <div class="container">
          <h2 class="text-center mb-4">Hubungi & Kunjungi Kami</h2>
          <div class="row align-items-center">
            <div class="col-md-6 mb-3">
              <ul class="list-unstyled fs-5">
                <li><strong>Alamat:</strong> Gereng RT001/RW004, Jl. Kp. Kandang, Hegarmukti, Kec. Cikarang Pusat,<br>Kabupaten Bekasi, Jawa Barat 17530</li>
                <li>
                  <strong>Telepon:</strong>
                  <a href="https://wa.me/6283896146678" target="_blank" class="text-success text-decoration-none">
                    0838-9614-6678 <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WA" width="20" style="margin-bottom:3px;">
                  </a>
                </li>
                <li><strong>Email:</strong> info@bengkelsaluyu.com</li>
              </ul>
            </div>
            <div class="col-md-6 mb-3">
              <iframe
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.208719929456!2d107.1762649!3d-6.346314!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e699b93774e373f%3A0xa5d153c3b062e83c!2sBengkel%20mobil%20saluyu!5e0!3m2!1sid!2sid!4v1719054217516!5m2!1sid!2sid"
                  width="100%" height="220" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
              </iframe>
            </div>
          </div>
        </div>
</section>

<footer class="bg-danger text-white text-center py-3">

    &copy; 2026 Bengkel Mobil Saluyu

</footer>

<style>

    html,
    body{
        margin:0;
        padding:0;
        background:#f5f5f5;
        overflow-x:hidden;
    }

    .navbar{
        margin-bottom:0 !important;
    }

    .hero-section{
        background:url('{{ asset('images/banner.jpg') }}') center center/cover no-repeat;
        min-height:100vh;
        position:relative;
        margin-top:0 !important;
        padding-top:0 !important;
    }

    .hero-overlay{
        background:rgba(0,0,0,0.6);
        min-height:100vh;
        display:flex;
        align-items:center;
    }

    .layanan-card{
        transition:0.3s;
    }

    .layanan-card:hover{
        transform:translateY(-5px);
    }

    .booking-section{
        background:#fff;
    }


    .katalog-section{
        background:#f5f7fb;
    }

    .katalog-title{
        font-size:48px;
        color:#1f2a44;
    }

    .katalog-subtitle{
        font-size:17px;
    }

    .katalog-card{
        transition:all 0.3s ease;
        overflow:hidden;
        background:#fff;
        border:none;
    }

    .katalog-card:hover{
        transform:translateY(-8px);
        box-shadow:0 15px 30px rgba(0,0,0,0.12);
    }

    .katalog-image-wrapper{
        height:220px;
        display:flex;
        align-items:center;
        justify-content:center;
        background:#fff;
        padding:20px;
    }

    .katalog-img{
        width:100%;
        height:180px;
        object-fit:contain;
        transition:0.3s;
    }

    .katalog-card:hover .katalog-img{
        transform:scale(1.05);
    }

    .katalog-name{
        font-size:20px;
        color:#1f2a44;
    }

    .harga-sparepart{
        color:#dc3545;
        font-weight:700;
        font-size:28px;
    }

    .stok-badge{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding:8px 18px;
        border-radius:50px;
        font-size:14px;
        font-weight:600;
        margin:auto;
    }

    .stok-badge.tersedia{
        background:#e8f7ee;
        color:#198754;
    }

    .stok-badge.habis{
        background:#f1f1f1;
        color:#6c757d;
    }

    .katalog-btn{
        border-radius:12px;
        padding:12px;
        font-weight:600;
        transition:0.3s;
    }

    .katalog-btn:hover{
        transform:translateY(-2px);
    }


@media(max-width:768px){

    .katalog-title{
        font-size:36px;
    }

    .katalog-image-wrapper{
        height:180px;
    }

    .katalog-img{
        height:140px;
    }

    .harga-sparepart{
        font-size:24px;
    }

}

</style>

<script>

    function selectService(serviceId){
        document.getElementById('service_id').value = serviceId;
    }

    document.addEventListener('DOMContentLoaded', function(){

        const bookingBtn = document.getElementById('btnBooking');
        const bookingForm = document.getElementById('bookingForm');

        if(bookingBtn){

            bookingBtn.addEventListener('click', function(){

                Swal.fire({
                    title: 'Kirim Booking?',
                    text: 'Pastikan data kendaraan dan layanan sudah benar.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Kirim!',
                    cancelButtonText: 'Batal'
                }).then((result) => {

                    if(result.isConfirmed){

                        Swal.fire({
                            title: 'Booking Berhasil!',
                            text: 'Data booking berhasil dikirim.',
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1500
                        });

                        setTimeout(() => {
                            bookingForm.submit();
                        }, 1500);

                    }

                });

            });

        }

    });

</script>

@endsection