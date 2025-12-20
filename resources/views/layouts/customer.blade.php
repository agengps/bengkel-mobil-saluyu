<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bengkel Mobil Saluyu')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/customer.css') }}">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger fixed-top shadow">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Bengkel Mobil Saluyu
        </a>

        <!-- Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-center gap-3">

                <li class="nav-item">
                    {{-- <a class="nav-link" href="{{ route('customer.services') }}">Layanan</a> --}}
                    <a class="nav-link" href="#">Layanan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.spareparts') }}">Katalog Sparepart</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.bookings') }}">Riwayat Booking</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cek-status') }}">Cek Status Kendaraan</a>
                </li>

                @auth
                    <li class="nav-item text-white small">
                        Halo, {{ auth()->user()->name }}
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm px-3">
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="btn btn-light btn-sm px-3">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm px-3">
                            Register
                        </a>
                    </li>
                @endauth

            </ul>
        </div>

    </div>
</nav>

<!-- CONTENT -->
<main class="#">
    @yield('content')
</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
