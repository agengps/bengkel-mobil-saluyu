@extends('layouts.admin')

@section('title', 'Laporan Booking')

@section('content')

<style>

    .custom-table{
        min-width: 1600px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .custom-table thead{
        background: #f8fafc;
    }

    .custom-table thead th{
        padding: 16px 14px;
        font-size: 13px;
        font-weight: 700;
        color: #495057;
        border-bottom: 1px solid #e9ecef;
        white-space: nowrap;
    }

    .custom-table tbody td{
        padding: 18px 14px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f5;
        font-size: 14px;
    }

    .custom-table tbody tr{
        transition: .2s;
    }

    .custom-table tbody tr:hover{
        background: #f8fbff;
    }

    .badge-custom{
        padding: 8px 14px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        min-width: 95px;
    }

    .plate-number{
        font-weight: 700;
        color: #212529;
    }

    .text-wrap-custom{
        max-width: 220px;
        line-height: 1.6;
        word-break: break-word;
    }

    .table-responsive::-webkit-scrollbar{
        height: 10px;
    }

    .table-responsive::-webkit-scrollbar-thumb{
        background: #cfd4da;
        border-radius: 20px;
    }

    .header-card{
        background: linear-gradient(135deg,#0d6efd,#0052cc);
    }

</style>

<div class="container-fluid py-3">

    <div class="header-card text-white rounded-4 shadow-sm p-4 mb-4 d-flex justify-content-between align-items-center">

        <div>

            <h2 class="fw-bold mb-1">

                Laporan Booking Servis

            </h2>

            <p class="mb-0">

                Data booking customer bengkel

            </p>

        </div>

        <div class="bg-light text-primary fw-semibold px-4 py-2 rounded-3">

            Total : {{ $bookings->count() }} Booking

        </div>

    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-3">

            <form method="GET">

                <div class="row g-2 align-items-center">

                    <div class="col-md-5">

                        <input type="text" name="search" class="form-control rounded-3" placeholder="Cari customer / kendaraan / layanan..." value="{{ request('search') }}">

                    </div>

                    <div class="col-md-3">

                        <input type="date" name="tanggal" class="form-control rounded-3" value="{{ request('tanggal') }}">

                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-primary w-100 rounded-3">

                            <i class="bi bi-search me-1"></i>
                            Filter

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="table-responsive">

            <table class="table custom-table align-middle mb-0">

                <thead>

                    <tr>

                        <th width="60">No</th>
                        <th width="160">Customer</th>
                        <th width="140">No HP</th>
                        <th width="220">Alamat</th>
                        <th width="150">Layanan</th>
                        <th width="170">Kendaraan</th>
                        <th width="120">Plat</th>
                        <th width="130">Mekanik</th>
                        <th width="120">Tanggal</th>
                        <th width="120" class="text-center">Status</th>
                        <th width="140" class="text-center">Pembayaran</th>
                        <th width="140">Total</th>
                        <th width="180">Keterangan</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($bookings as $booking)

                    @php

                        $mechanic = optional($booking->mechanicAssignment)->mechanic;

                    @endphp

                    <tr>

                        <td class="fw-semibold text-center">

                            {{ $loop->iteration }}

                        </td>

                        <td>

                            <div class="fw-bold text-dark">

                                {{ $booking->user->name ?? '-' }}

                            </div>

                        </td>

                        <td>

                            <div class="small">

                                {{ $booking->phone_number ?? '-' }}

                            </div>

                        </td>

                        <td>

                            <div class="text-muted small text-wrap-custom">

                                {{ $booking->address ?? '-' }}

                            </div>

                        </td>

                        <td>

                            <span class="fw-semibold">

                                {{ $booking->service->name ?? '-' }}

                            </span>

                        </td>

                        <td>

                            <div class="fw-semibold">

                                {{ $booking->vehicle_name ?? '-' }}

                            </div>

                        </td>

                        <td>

                            <span class="plate-number">

                                {{ strtoupper($booking->plate_number ?? '-') }}

                            </span>

                        </td>

                        <td>

                            {{ $mechanic->name ?? '-' }}

                        </td>

                        <td>

                            <div class="small">

                                {{ $booking->booking_date ? \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') : '-' }}

                            </div>

                        </td>

                        <td class="text-center">

                            @if ($booking->status === 'menunggu')

                                <span class="badge bg-warning text-dark badge-custom">

                                    Menunggu

                                </span>

                            @elseif ($booking->status === 'diproses')

                                <span class="badge bg-primary badge-custom">

                                    Diproses

                                </span>

                            @elseif ($booking->status === 'selesai')

                                <span class="badge bg-success badge-custom">

                                    Selesai

                                </span>

                            @elseif ($booking->status === 'ditolak')

                                <span class="badge bg-danger badge-custom">

                                    Ditolak

                                </span>

                            @else

                                <span class="badge bg-secondary badge-custom">

                                    Unknown

                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            @if($booking->payment_status == 'lunas')

                                <span class="badge bg-success badge-custom">

                                    Lunas

                                </span>

                            @elseif($booking->payment_status == 'pending')

                                <span class="badge bg-warning text-dark badge-custom">

                                    Pending

                                </span>

                            @else

                                <span class="badge bg-secondary badge-custom">

                                    Belum Bayar

                                </span>

                            @endif

                        </td>

                        <td>

                            <span class="fw-bold text-primary text-nowrap">

                                Rp {{ number_format($booking->grand_total ?? 0,0,',','.') }}

                            </span>

                        </td>

                        <td>

                            <div class="small text-muted text-wrap-custom">

                                @if ($booking->status === 'ditolak')

                                    {{ $booking->rejection_reason ?? '-' }}

                                @else

                                    {{ $booking->keterangan ?? '-' }}

                                @endif

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="13"
                            class="text-center py-5 text-muted">

                            <i class="bi bi-receipt fs-1 d-block mb-2"></i>

                            Laporan booking masih kosong

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection