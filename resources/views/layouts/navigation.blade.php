<nav class="navbar navbar-expand-lg navbar-dark bg-danger px-4">

    <div class="container-fluid">

        <!-- Brand -->
        <a class="navbar-brand fw-bold text-white" href="{{ url('/') }}">
            Bengkel Mobil Saluyu
        </a>

        <!-- Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse justify-content-between" id="navbarNav">

            <!-- Menu kiri -->
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->is('/') ? 'fw-bold text-warning' : '' }}" href="{{ url('/') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('layanan') ? 'fw-bold text-warning' : '' }}" href="#">
                        Layanan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('sparepart') ? 'fw-bold text-warning' : '' }}" href="#">
                        Katalog Sparepart
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('booking.index') ? 'fw-bold text-warning' : '' }}" href="#">
                        Riwayat Booking
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white {{ request()->routeIs('cek-status') ? 'fw-bold text-warning' : '' }}" href="{{ route('cek-status') }}">
                        Cek Status Kendaraan
                    </a>
                </li>
            </ul>

            <!-- Menu kanan -->
            <ul class="navbar-nav">

                @auth
                <li class="nav-item d-flex align-items-center me-3">
                    <span class="text-white">
                        Halo, {{ Auth::user()->name }}
                    </span>
                </li>

                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">
                            Logout
                        </button>
                    </form>
                </li>
                @endauth

                @guest
                <li class="nav-item">
                    <a class="btn btn-outline-light btn-sm me-2" href="{{ route('login') }}">
                        Login
                    </a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-light btn-sm" href="{{ route('register') }}">
                        Register
                    </a>
                </li>
                @endguest

            </ul>

        </div>

    </div>

</nav>