@extends('layouts.customer')

@section('title', 'Detail Booking')

@section('content')

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

    body{
        background:#f5f6fa;
    }

    .detail-card{
        border:none;
        border-radius:20px;
        box-shadow:0 5px 20px rgba(0,0,0,.06);
        overflow:hidden;
    }

    .detail-header{
        background:linear-gradient(135deg,#dc3545,#ff4d5a);
        color:white;
        padding:25px;
    }

    .detail-title{
        font-size:28px;
        font-weight:700;
    }

    .info-label{
        font-size:13px;
        color:#6c757d;
        margin-bottom:5px;
    }

    .info-value{
        font-size:18px;
        font-weight:600;
        color:#212529;
    }

    .section-title{
        font-size:20px;
        font-weight:700;
        margin-bottom:25px;
        color:#dc3545;
    }

    .badge-status{
        padding:8px 14px;
        border-radius:30px;
        font-size:13px;
    }

    .payment-image{
        width:100%;
        border-radius:15px;
        object-fit:cover;
        max-height:350px;
    }

    .price-box{
        background:#f8f9fa;
        border-radius:16px;
        padding:20px;
    }

    .price-item{
        display:flex;
        justify-content:space-between;
        margin-bottom:15px;
    }

    .grand-total{
        font-size:22px;
        font-weight:700;
        color:#dc3545;
    }

</style>

<div class="container py-5 mt-4">

    @php

        $mechanic = optional($booking->mechanicAssignment)->mechanic;

        $paymentStatus = strtolower(trim($booking->payment_status));

        if($paymentStatus == 'lunas'){
            $paymentClass = 'bg-success';
            $paymentLabel = 'Lunas';
        }elseif($paymentStatus == 'pending'){
            $paymentClass = 'bg-warning text-dark';
            $paymentLabel = 'Menunggu';
        }elseif($paymentStatus == 'ditolak'){
            $paymentClass = 'bg-danger';
            $paymentLabel = 'Ditolak';
        }else{
            $paymentClass = 'bg-secondary';
            $paymentLabel = 'Belum Bayar';
        }

    @endphp

    <div class="card detail-card mb-4">

        <div class="detail-header d-flex justify-content-between align-items-center flex-wrap">

            <div>

                <div class="detail-title">
                    Detail Booking
                </div>

                <small>
                    Kode: BK-{{ $booking->id }} / {{ $booking->user->name ?? '-' }}
                </small>

            </div>

            <div>

                <a href="{{ url()->previous() }}" class="btn btn-light">

                    <i class="bi bi-arrow"></i>
                    Kembali

                </a>

            </div>

        </div>

    </div>

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card detail-card h-100">

                <div class="card-body">

                    <div class="section-title">

                        Informasi Booking

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-4">

                            <div class="info-label">
                                Kendaraan
                            </div>

                            <div class="info-value">
                                {{ $booking->vehicle_name ?? '-' }}
                            </div>

                        </div>

                        <div class="col-md-6 mb-4">

                            <div class="info-label">
                                No Plat
                            </div>

                            <div class="info-value">
                                {{ strtoupper($booking->plate_number ?? '-') }}
                            </div>

                        </div>

                        <div class="col-md-6 mb-4">

                            <div class="info-label">
                                Layanan
                            </div>

                            <div class="info-value">
                                {{ $booking->service->name ?? '-' }}
                            </div>

                        </div>

                        <div class="col-md-6 mb-4">

                            <div class="info-label">
                                Mekanik
                            </div>

                            <div class="info-value">
                                {{ $mechanic->name ?? '-' }}
                            </div>

                        </div>

                        <div class="col-md-6 mb-4">

                            <div class="info-label">
                                Status Booking
                            </div>

                            <div>

                                @if($booking->status == 'selesai')

                                    <span class="badge bg-success badge-status">
                                        Selesai
                                    </span>

                                @elseif($booking->status == 'diproses')

                                    <span class="badge bg-primary badge-status">
                                        Diproses
                                    </span>

                                @elseif($booking->status == 'ditolak')

                                    <span class="badge bg-danger badge-status">
                                        Ditolak
                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark badge-status">
                                        Menunggu
                                    </span>

                                @endif

                            </div>

                        </div>

                        <div class="col-md-6 mb-4">

                            <div class="info-label">
                                Status Pembayaran
                            </div>

                            <div>

                                <span class="badge {{ $paymentClass }} badge-status">

                                    {{ $paymentLabel }}

                                </span>

                            </div>

                        </div>

                    </div>

                    <hr>

                    <div class="info-label mb-2">
                        Keterangan Admin
                    </div>

                    <div class="alert alert-light border">

                        {{ $booking->keterangan ?? 'Belum ada keterangan admin' }}

                    </div>

                </div>

            </div>

        </div>

    <div class="card detail-card mt-4">

        <div class="card-body">

            <div class="section-title">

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

                <div class="d-flex justify-content-between grand-total">

                    <span>Grand Total</span>

                    <span>

                        Rp {{ number_format($booking->grand_total ?? 0,0,',','.') }}

                    </span>

                </div>

            </div>

        </div>

    </div>

    <div class="card detail-card mt-4">

        <div class="card-body">

            <div class="section-title">

                Sparepart Digunakan

            </div>

            @if($booking->spareparts->count() > 0)

                <div class="table-responsive">

                    <table class="table table-bordered">

                        <thead class="table-danger">

                            <tr>

                                <th>No</th>
                                <th>Sparepart</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>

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

                <div class="alert alert-warning">

                    Tidak ada sparepart digunakan

                </div>

            @endif

        </div>

    </div>

</div>

@endsection