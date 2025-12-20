<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #4e54c8, #3f37ff);
        }
        .sidebar a {
            color: #ffffff;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            border-radius: 8px;
            margin-bottom: 6px;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,0.2);
        }
        .content {
            margin-left: 260px;
            padding: 30px;
        }
        .sidebar .menu-title {
            font-size: 12px;
            text-transform: uppercase;
            opacity: 0.7;
            margin: 15px 0 8px;
            padding-left: 20px;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar position-fixed p-3">
    <h4 class="text-white fw-bold mb-4">Halo Admin</h4>

    <!-- DASHBOARD -->
    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>

    <div class="menu-title text-white">Operasional</div>

    <!-- BOOKING -->
    <a href="{{ route('admin.bookings.index') }}"
       class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-event me-2"></i> Manajemen Booking
    </a>

    <!-- MEKANIK -->
    <a href="{{ route('admin.mechanics.index') }}"
       class="{{ request()->routeIs('admin.mechanics.*') ? 'active' : '' }}">
        <i class="bi bi-person-gear me-2"></i> Manajemen Mekanik
    </a>

    <!-- SPAREPART -->
    <a href="{{ route('admin.spareparts.index') }}"
       class="{{ request()->routeIs('admin.spareparts.*') ? 'active' : '' }}">
        <i class="bi bi-box-seam me-2"></i> Manajemen Sparepart
    </a>

    <!-- LAYANAN -->
    <a href="{{ route('admin.services.index') }}"
       class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
        <i class="bi bi-tools me-2"></i> Manajemen Layanan
    </a>

    <div class="menu-title text-white">Laporan</div>

    <!-- LAPORAN BOOKING -->
    <a href="{{ route('admin.reports.bookings') }}"
       class="{{ request()->routeIs('admin.reports.bookings') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-text me-2"></i> Laporan Booking
    </a>

    
    {{-- <a href="{{ route('admin.reports.services') }}"
       class="nav-link {{ request()->routeIs('admin.reports.services') ? 'active' : '' }}">
        <i class="bi bi-wrench-adjustable"></i>
        Laporan Layanan
    </a>

    <a href="{{ route('admin.reports.spareparts') }}"
        class="{{ request()->routeIs('admin.reports.spareparts') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-text me-2"></i> Laporan Sparepart
    </a>

    <a href="{{ route('admin.reports.sparepart.sales') }}"
        class="{{ request()->routeIs('admin.reports.sparepart.sales') ? 'active' : '' }}">
        <i class="bi bi-cash-stack me-2"></i> Laporan Penjualan Sparepart
    </a> --}}





    
    <!-- <a href="{{ route('admin.reports.services') }}"
       class="{{ request()->routeIs('admin.reports.services') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan Layanan
    </a> -->

    <!-- LAPORAN SPAREPART -->
    <!-- <a href="{{ route('admin.reports.spareparts') }}"
       class="{{ request()->routeIs('admin.reports.spareparts') ? 'active' : '' }}">
        <i class="bi bi-archive me-2"></i> Laporan Sparepart
    </a> -->

   

    <hr class="text-white">

    <!-- LOGOUT -->
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="bi bi-box-arrow-right me-2"></i> Logout
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</div>

<!-- CONTENT -->
<div class="content">
    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
