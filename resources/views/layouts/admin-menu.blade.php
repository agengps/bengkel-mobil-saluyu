<a href="{{ route('admin.dashboard') }}"
class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<div class="menu-title">
Operasional
</div>

<a href="{{ route('admin.bookings.index') }}"
class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
<i class="bi bi-calendar-event"></i>
Manajemen Booking
</a>

<a href="{{ route('admin.services.index') }}"
class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
<i class="bi bi-tools"></i>
Manajemen Layanan
</a>

<a href="{{ route('admin.spareparts.index') }}"
class="{{ request()->routeIs('admin.spareparts.*') ? 'active' : '' }}">
<i class="bi bi-box-seam"></i>
Manajemen Sparepart
</a>

<a href="{{ route('admin.mechanics.index') }}"
class="{{ request()->routeIs('admin.mechanics.*') ? 'active' : '' }}">
<i class="bi bi-person-gear"></i>
Manajemen Mekanik
</a>

<div class="menu-title">
Laporan
</div>

<a href="{{ route('admin.reports.bookings') }}">
<i class="bi bi-file-earmark-text"></i>
Laporan Booking Servis
</a>

<a href="{{ route('admin.sparepart_usages.index') }}">
<i class="bi bi-file-earmark-text"></i>
Laporan Sparepart
</a>

<hr>

<a href="{{ route('logout') }}"
onclick="event.preventDefault();document.getElementById('logout-form').submit();">

<i class="bi bi-box-arrow-right"></i>
Logout

</a>

<form id="logout-form"
action="{{ route('logout') }}"
method="POST"
class="d-none">

@csrf

</form>