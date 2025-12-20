@extends('layouts.customer')

@section('title', 'Riwayat Booking')

@section('content')

{{-- JARAK DARI NAVBAR --}}
<div style="margin-top:120px"></div>

<div class="container mb-5">

    <!-- JUDUL -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">Riwayat Booking Anda</h2>
        <p class="text-muted">Berikut riwayat layanan kendaraan Anda</p>
    </div>

    <!-- FILTER -->
    <form method="GET" class="row g-3 mb-4 justify-content-center">
        <div class="col-md-4">
            <input type="text"
                   name="search"
                   class="form-control form-control-lg"
                   placeholder="Cari layanan / kendaraan / plat"
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select form-select-lg">
                <option value="">Semua Status</option>
                <option value="menunggu">Menunggu</option>
                <option value="diproses">Diproses</option>
                <option value="selesai">Selesai</option>
                <option value="ditolak">Ditolak</option>
            </select>
        </div>

        <div class="col-md-2 d-grid">
            <button class="btn btn-danger btn-lg">Filter</button>
        </div>

        <div class="col-md-2 d-grid">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg">
                Kembali
            </a>
        </div>
    </form>

    <!-- CARD TABLE -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table align-middle mb-0 text-center">
                    <thead class="border-bottom">
                        <tr class="fw-semibold">
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Kendaraan</th>
                            <th>Plat Nomor</th>
                            <th>Layanan</th>
                            <th>Status</th>
                            <th>Alasan Ditolak</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bookings as $booking)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}</td>
                            <td>{{ $booking->vehicle_name }}</td>
                            <td>{{ $booking->plate_number }}</td>
                            <td>{{ $booking->service->name }}</td>
                            <td>
                                @if($booking->status == 'menunggu')
                                    <span class="badge bg-warning text-dark px-3 py-2">Menunggu</span>
                                @elseif($booking->status == 'diproses')
                                    <span class="badge bg-primary px-3 py-2">Diproses</span>
                                @elseif($booking->status == 'selesai')
                                    <span class="badge bg-success px-3 py-2">Selesai</span>
                                @else
                                    <span class="badge bg-danger px-3 py-2">Ditolak</span>
                                @endif
                            </td>
                            <td>{{ $booking->rejection_reason ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-5 text-muted">
                                Belum ada riwayat booking
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection
