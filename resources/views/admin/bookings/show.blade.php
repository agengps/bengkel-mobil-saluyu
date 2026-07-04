@extends('layouts.admin')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

    body{
        background:#f4f7fb;
    }

    .page-header{
        background:linear-gradient(135deg,#0d6efd,#0047b3);
        border-radius:24px;
        padding:30px;
        color:white;
        margin-bottom:30px;
        box-shadow:0 10px 25px rgba(13,110,253,.20);
    }

    .page-title{
        font-size:34px;
        font-weight:700;
        margin-bottom:6px;
    }

    .page-subtitle{
        opacity:.9;
        font-size:15px;
    }

    .back-btn{
        display:inline-flex;
        align-items:center;
        gap:10px;
        background:white;
        color:#0d6efd;
        padding:12px 20px;
        border-radius:16px;
        text-decoration:none;
        font-weight:700;
        box-shadow:0 8px 20px rgba(0,0,0,.10);
        transition:.25s;
    }

    .back-btn:hover{
        transform:translateY(-2px);
        color:#0d6efd;
    }

    .modern-card{
        border:none;
        border-radius:24px;
        overflow:hidden;
        box-shadow:0 5px 20px rgba(0,0,0,.06);
        background:white;
    }

    .card-body{
        padding:30px;
    }

    .section-title{
        font-size:22px;
        font-weight:700;
        color:#0d6efd;
        margin-bottom:28px;
    }

    .info-item{
        margin-bottom:24px;
    }

    .info-label{
        font-size:13px;
        color:#6c757d;
        margin-bottom:8px;
        display:flex;
        align-items:center;
        gap:8px;
    }

    .info-label i{
        color:#0d6efd;
    }

    .info-value{
        font-size:18px;
        font-weight:600;
        color:#212529;
        word-break:break-word;
        line-height:1.6;
    }

    .admin-note{
        background:#f8fbff;
        border-left:5px solid #0d6efd;
        border-radius:16px;
        padding:18px;
        color:#495057;
        font-size:15px;
        line-height:1.7;
    }

    .payment-image{
        width:100%;
        height:350px;
        object-fit:cover;
        border-radius:22px;
        border:4px solid #eef3ff;
    }

    .price-box{
        background:#f8fbff;
        border-radius:20px;
        padding:25px;
    }

    .price-item{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px;
        font-size:16px;
    }

    .grand-total{
        background:linear-gradient(135deg,#0d6efd,#0052cc);
        color:white;
        border-radius:20px;
        padding:22px;
        display:flex;
        justify-content:space-between;
        align-items:center;
        font-size:22px;
        font-weight:700;
        box-shadow:0 10px 20px rgba(13,110,253,.20);
    }

    .mini-stat{
        background:white;
        border-radius:18px;
        padding:20px;
        text-align:center;
        box-shadow:0 5px 15px rgba(0,0,0,.05);
        height:100%;
    }

    .mini-stat small{
        color:#6c757d;
        display:block;
        margin-bottom:10px;
    }

    .mini-stat h4{
        color:#0d6efd;
        font-weight:700;
        margin:0;
        font-size:20px;
    }

    .badge-status{
        padding:10px 18px;
        border-radius:30px;
        font-size:13px;
        font-weight:600;
    }

    .table{
        border-radius:18px;
        overflow:hidden;
    }

    .table thead th{
        background:#f8fafc;
        border:none;
        padding:16px;
        font-size:14px;
    }

    .table tbody td{
        padding:16px;
        vertical-align:middle;
    }

</style>

<div class="container-fluid py-3">

    @php

        $mechanic = optional($booking->mechanicAssignment)->mechanic;

    @endphp

    <div class="page-header">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>

                <div class="page-title">

                    <i class="bi bi-receipt-cutoff"></i>
                    Detail Booking Customer

                </div>

                <div class="page-subtitle">

                    Informasi lengkap booking dan pembayaran customer

                </div>

            </div>

            <a href="{{ route('admin.bookings.index') }}"
               class="back-btn">

                <i class="bi bi-arrow-left"></i>

                Kembali

            </a>

        </div>

    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-3">

            <div class="mini-stat">

                <small>Total Pembayaran</small>

                <h4>

                    Rp {{ number_format($booking->grand_total ?? 0,0,',','.') }}

                </h4>

            </div>

        </div>

        <div class="col-md-3">

            <div class="mini-stat">

                <small>Status Booking</small>

                <h4>

                    {{ ucfirst($booking->status) }}

                </h4>

            </div>

        </div>

        <div class="col-md-3">

            <div class="mini-stat">

                <small>Mekanik</small>

                <h4>

                    {{ $mechanic->name ?? '-' }}

                </h4>

            </div>

        </div>

        <div class="col-md-3">

            <div class="mini-stat">

                <small>Status Pembayaran</small>

                <div class="mt-2">

                    @if($booking->payment_status == 'lunas')

                        <span class="badge bg-success badge-status">

                            Lunas

                        </span>

                    @elseif($booking->payment_status == 'pending')

                        <span class="badge bg-warning text-dark badge-status">

                            Pending

                        </span>

                    @else

                        <span class="badge bg-secondary badge-status">

                            Belum Bayar

                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card modern-card h-100">

                <div class="card-body">

                    <div class="section-title">

                        <i class="bi bi-info-circle"></i>
                        
                        Informasi Booking

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <div class="info-item">

                                <div class="info-label">

                                    <i class="bi bi-person"></i>
                                    Customer

                                </div>

                                <div class="info-value">

                                    {{ $booking->user->name ?? '-' }}

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="info-item">

                                <div class="info-label">

                                    <i class="bi bi-telephone"></i>
                                    No HP

                                </div>

                                <div class="info-value">

                                    {{ $booking->phone_number ?? '-' }}

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="info-item">

                                <div class="info-label">

                                    <i class="bi bi-car-front"></i>
                                    Kendaraan

                                </div>

                                <div class="info-value">

                                    {{ $booking->vehicle_name ?? '-' }}

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="info-item">

                                <div class="info-label">

                                    <i class="bi bi-upc-scan"></i>
                                    No Plat

                                </div>

                                <div class="info-value">

                                    {{ strtoupper($booking->plate_number ?? '-') }}

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="info-item">

                                <div class="info-label">

                                    <i class="bi bi-tools"></i>
                                    Layanan

                                </div>

                                <div class="info-value">

                                    {{ $booking->service->name ?? '-' }}

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="info-item">

                                <div class="info-label">

                                    <i class="bi bi-calendar-event"></i>
                                    Tanggal Booking

                                </div>

                                <div class="info-value">

                                    {{ $booking->booking_date ? \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') : '-' }}

                                </div>

                            </div>

                        </div>

                        <div class="col-md-12">

                            <div class="info-item">

                                <div class="info-label">

                                    <i class="bi bi-geo-alt"></i>
                                    Alamat Customer

                                </div>

                                <div class="admin-note">

                                    {{ $booking->address ?? '-' }}

                                </div>

                            </div>

                        </div>

                        <div class="col-md-12">

                            <div class="info-item">

                                <div class="info-label">

                                    <i class="bi bi-chat-dots"></i>
                                    Keluhan Customer

                                </div>

                                <div class="admin-note">

                                    {{ $booking->complaint ?? 'Tidak ada keluhan' }}

                                </div>

                            </div>

                        </div>

                    </div>

                    <hr>

                    <div>

                        <div class="info-label mb-2">

                            <i class="bi bi-chat-left-text"></i>
                            Keterangan Admin

                        </div>

                        <div class="admin-note">

                            {{ $booking->keterangan ?? 'Belum ada keterangan admin' }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    <div class="card modern-card mt-4">

        <div class="card-body">

            <div class="section-title">

                <i class="bi bi-cash-stack"></i>
                Rincian Pembayaran

            </div>

            <div class="price-box">

                <div class="price-item">

                    <span>Biaya Jasa</span>

                    <strong>

                        Rp {{ number_format($booking->service_price ?? 0,0,',','.') }}

                    </strong>

                </div>

                <div class="price-item">

                    <span>Biaya Sparepart</span>

                    <strong>

                        Rp {{ number_format($booking->sparepart_price ?? 0,0,',','.') }}

                    </strong>

                </div>

                <hr>

                <div class="grand-total">

                    <span>Grand Total</span>

                    <span>

                        Rp {{ number_format($booking->grand_total ?? 0,0,',','.') }}

                    </span>

                </div>

            </div>

        </div>

    </div>

    <div class="card modern-card mt-4">

        <div class="card-body">

            <div class="section-title">

                <i class="bi bi-tools"></i>
                Sparepart Digunakan

            </div>

            @if($booking->spareparts->count() > 0)

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>

                            <tr>

                                <th width="60">No</th>
                                <th>Nama Sparepart</th>
                                <th width="100">Qty</th>
                                <th width="180">Harga</th>
                                <th width="180">Subtotal</th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($booking->spareparts as $item)

                                <tr>

                                    <td>

                                        {{ $loop->iteration }}

                                    </td>

                                    <td>

                                        {{ $item->sparepart->name ?? '-' }}

                                    </td>

                                    <td>

                                        {{ $item->qty }}

                                    </td>

                                    <td>

                                        Rp {{ number_format($item->price ?? 0,0,',','.') }}

                                    </td>

                                    <td>

                                        Rp {{ number_format(($item->qty * $item->price),0,',','.') }}

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="alert alert-warning border-0">

                    Belum ada sparepart digunakan

                </div>

            @endif

        </div>

    </div>

</div>

@endsection

