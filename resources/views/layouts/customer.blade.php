<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bengkel Mobil Saluyu')</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

   
    <link rel="stylesheet" href="{{ asset('css/customer.css') }}">

    <style>
    body {
        padding-top: 72px; 
    }

</style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-danger fixed-top shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Bengkel Mobil Saluyu
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto gap-2 gap-lg-3 mt-3 mt-lg-0">

                <li class="nav-item text-white small d-lg-flex align-items-center">
                    <a class="nav-link" href="{{ url('/') }}#layanan">Layanan</a>
                </li>

                <li class="nav-item text-white small d-lg-flex align-items-center">
                    <a class="nav-link" href="{{ url('/') }}#katalog">Katalog Sparepart</a>
                </li>

                <li class="nav-item text-white small d-lg-flex align-items-center">
                    <a class="nav-link" href="{{ route('customer.bookings') }}">Riwayat Booking</a>
                </li>

                <li class="nav-item text-white small d-lg-flex align-items-center">
                    <a class="nav-link" href="{{ route('cek-status') }}">Cek Status Kendaraan</a>
                </li>

                @auth
                    <li class="nav-item text-white small d-lg-flex align-items-center">
                        Halo, {{ auth()->user()->name }}
                    </li>

                    <li class="nav-item text-white small d-lg-flex align-items-center">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm px-3">
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item text-white small d-lg-flex align-items-center">
                        <a href="{{ route('login') }}" class="btn btn-light btn-sm px-3">
                            Login
                        </a>
                    </li>

                    <li class="nav-item text-white small d-lg-flex align-items-center">
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm px-3">
                            Register
                        </a>
                    </li>
                @endauth

            </ul>
        </div>

    </div>
</nav>

<main class="main-content">
    @yield('content')
</main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


@stack('scripts')

</body>
</html>
