@extends('layouts.customer')

@section('title', 'Riwayat Booking')

@section('content')
<style>
    body {
        background: #f5f6fa;
    }

    .booking-title {
        color: #dc3545;
        font-weight: 700;
        font-size: 34px;
    }

    .booking-subtitle {
        color: #6c757d;
        font-size: 15px;
    }

    .search-box {
        border-radius: 14px;
        height: 52px;
        border: 1px solid #dee2e6;
        padding-left: 18px;
        box-shadow: none !important;
    }

    .booking-card {
        border: none;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .06);
        background: white;
    }

    .booking-header {
        background: linear-gradient(135deg, #dc3545, #ff4d5a);
        color: white;
        padding: 22px 28px;
    }

    .booking-header h5 {
        margin: 0;
        font-weight: 700;
        font-size: 22px;
    }

    .booking-header small {
        opacity: .9;
        font-size: 14px;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: #fff;
        color: #495057;
        border-bottom: 1px solid #e9ecef;
        padding: 16px 14px;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 18px 14px;
        font-size: 14px;
        vertical-align: middle;
        border-color: #f1f3f5;
        white-space: nowrap;
    }

    .table tbody tr {
        transition: .2s;
    }

    .table tbody tr:hover {
        background: #fff8f8;
    }

    .vehicle-name {
        font-weight: 600;
        color: #212529;
    }

    .service-name {
        color: #6c757d;
        font-size: 13px;
    }

    .price-text {
        font-weight: 700;
        color: #dc3545;
    }

    .badge-custom {
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-detail {
        background: #0dcaf0;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-detail:hover {
        background: #0aa8c9;
        color: white;
    }

    .btn-upload {
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-upload:hover {
        background: #bb2d3b;
        color: white;
    }

    .proof-link {
        text-decoration: none;
        font-weight: 600;
        color: #dc3545;
    }

    .proof-link:hover {
        text-decoration: underline;
    }

    .empty-data {
        padding: 45px !important;
        color: #999;
    }

    .table-responsive::-webkit-scrollbar {
        height: 8px;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #d0d0d0;
        border-radius: 20px;
    }
</style>

<div class="container py-5 mt-5">
    <div class="text-center mb-5">
        <h1 class="booking-title">Riwayat Booking Anda</h1>
        <p class="booking-subtitle">Pantau status servis dan pembayaran kendaraan Anda</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="row justify-content-center mb-4">
        <div class="col-md-6">
            <input type="text" id="searchInput" class="form-control search-box" placeholder="Cari layanan / kendaraan / plat nomor...">
        </div>
    </div>

    <div class="card booking-card">
        <div class="booking-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5>Data Booking</h5>
            <small>Total: {{ $bookings->count() }} booking</small>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kendaraan</th>
                        <th>No Plat</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($bookings as $booking)
                        @php
                            
                            $total = $booking->status == 'selesai' ? ($booking->grand_total ?? 0) : 0;

                            $statusMap = [
                                'menunggu' => ['label' => 'Menunggu', 'class' => 'bg-warning text-dark'],
                                'diproses' => ['label' => 'Diproses', 'class' => 'bg-primary'],
                                'selesai'  => ['label' => 'Selesai', 'class' => 'bg-success'],
                                'ditolak'  => ['label' => 'Ditolak', 'class' => 'bg-danger'],
                            ];

                            $status = $statusMap[$booking->status] ?? [
                                'label' => ucfirst($booking->status),
                                'class' => 'bg-secondary'
                            ];

                            $paymentStatus = strtolower(trim($booking->getRawOriginal('payment_status') ?? ''));
                            
                            $paymentMap = [
                                'lunas'   => ['label' => 'Lunas', 'class' => 'bg-success'],
                                'pending' => ['label' => 'Pending', 'class' => 'bg-warning text-dark'],
                                'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-danger'],
                            ];

                            $payment = $paymentMap[$paymentStatus] ?? [
                                'label' => 'Belum Bayar',
                                'class' => 'bg-secondary'
                            ];
                        @endphp

                        <tr onclick="window.location='{{ route('customer.bookings.show', $booking->id) }}'" style="cursor:pointer;">
                            <td class="fw-semibold">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $booking->booking_date ? \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') : '-' }}
                            </td>

                            <td>
                                <div class="vehicle-name">{{ $booking->vehicle_name }}</div>
                                <div class="service-name">{{ $booking->service->name ?? '-' }}</div>
                            </td>

                            <td>
                                {{ strtoupper($booking->plate_number) }}
                            </td>

                            <td>
                                <span class="badge badge-custom {{ $status['class'] }}">
                                    {{ $status['label'] }}
                                </span>
                            </td>

                            <td>
                                @if($booking->status == 'selesai')
                                    <div class="price-text">
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </div>
                                @else
                                    <span class="text-muted fw-semibold">Menunggu Mekanik</span>
                                @endif
                            </td>

                            <td>
                                <span class="badge badge-custom {{ $payment['class'] }}">
                                    {{ $payment['label'] }}
                                </span>
                            </td>

                            <td>
                                @if($booking->status == 'ditolak')
                                    <div class="text-danger fw-semibold">
                                        {{ $booking->keterangan ?? $booking->rejection_reason ?? 'Booking ditolak oleh admin' }}
                                    </div>
                                @elseif($booking->keterangan)
                                    <div class="text-muted">
                                        {{ $booking->keterangan }}
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td onclick="event.stopPropagation()">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('customer.bookings.show', $booking->id) }}" class="btn btn-detail btn-sm">
                                        Detail
                                    </a>

                                    @if($booking->status === 'selesai' && $paymentStatus !== 'lunas')
                                        <a href="{{ route('customer.payment.form', $booking->id) }}" class="btn btn-upload btn-sm">
                                            Bayar
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center empty-data">
                                <i class="bi bi-receipt fs-1 d-block mb-3"></i>
                                Belum ada data booking
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableBody tr');

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>
@endsection