@extends('layouts.admin')

@section('title', 'Laporan Sparepart')

@section('content')

<div class="container-fluid py-3">

    <div class="bg-primary text-white rounded-4 shadow-sm p-4 mb-4 d-flex justify-content-between align-items-center">

        <div>
            <h2 class="fw-bold mb-1">Laporan Sparepart</h2>
            <p class="mb-0">
                Data penggunaan dan penjualan sparepart
            </p>
        </div>

        <div class="bg-light text-primary fw-semibold px-4 py-2 rounded-3">
            Total :
            {{ $usages->count() + $sales->count() }} Data
        </div>

    </div>


    @php
        $groupedUsages = $usages->groupBy('booking_id');
    @endphp

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">

        <div class="d-flex justify-content-between align-items-center p-4 border-bottom">

            <div>
                <h5 class="fw-bold text-primary mb-1">
                    Penggunaan Sparepart
                </h5>

                <small class="text-muted">
                    Data sparepart yang digunakan pada service kendaraan
                </small>
            </div>

            <a href="{{ route('admin.sparepart_usages.create') }}" class="btn btn-primary rounded-3 px-4">

                <i class="bi bi-plus-lg me-1"></i>
                Tambah Penggunaan

            </a>

        </div>

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead style="background:#f8fafc;">

                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="py-3">Customer</th>
                        <th class="py-3">Kendaraan</th>
                        <th class="py-3">Sparepart Digunakan</th>
                        <th class="py-3 text-center">Total Qty</th>
                        <th class="py-3">Total Harga</th>
                        <th class="py-3">Tanggal</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($groupedUsages as $bookingId => $items)

                    @php

                        $booking = $items->first()->booking;

                        $totalQty = $items->sum('qty');

                        $totalHarga = $items->sum('subtotal');

                    @endphp

                    <tr class="border-top">

                        <td class="px-4 fw-semibold">
                            {{ $loop->iteration }}
                        </td>

                        <td>

                            <div class="fw-semibold text-dark">
                                {{ $booking->user->name ?? '-' }}
                            </div>

                        </td>

                        <td>
                            {{ $booking->vehicle_name ?? '-' }}
                        </td>

                        <td>

                            <div class="d-flex flex-wrap gap-1">

                                @foreach($items as $item)

                                    <span class="badge bg-primary">

                                        {{ $item->sparepart->name }}
                                        ({{ $item->qty }})

                                    </span>

                                @endforeach

                            </div>

                        </td>

                        <td class="text-center">

                            <span class="badge bg-success rounded-pill px-3 py-2">

                                {{ $totalQty }}

                            </span>

                        </td>

                        <td>

                            <span class="fw-bold text-success">

                                Rp {{ number_format($totalHarga,0,',','.') }}

                            </span>

                        </td>

                        <td>

                            {{ optional($booking->created_at)->format('d-m-Y') }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7" class="text-center py-5 text-muted">

                            <i class="bi bi-tools fs-1 d-block mb-2"></i>

                            Belum ada data penggunaan sparepart

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="d-flex justify-content-between align-items-center p-4 border-bottom">

            <div>
                <h5 class="fw-bold text-success mb-1">
                    Penjualan Sparepart
                </h5>

                <small class="text-muted">
                    Data transaksi penjualan sparepart customer
                </small>
            </div>

            <a href="{{ route('admin.sparepart_sales.create') }}" class="btn btn-success rounded-3 px-4">

                <i class="bi bi-plus-lg me-1"></i>
                Tambah Penjualan

            </a>

        </div>

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead style="background:#f8fafc;">

                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="py-3">Customer</th>
                        <th class="py-3">Sparepart</th>
                        <th class="py-3 text-center">Qty</th>
                        <th class="py-3">Total</th>
                        <th class="py-3">Tanggal</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($sales as $sale)

                    <tr class="border-top">

                        <td class="px-4 fw-semibold">
                            {{ $loop->iteration }}
                        </td>

                        <td>

                            <div class="fw-semibold text-dark">
                                {{ $sale->customer_name }}
                            </div>

                        </td>

                        <td>

                            <span class="fw-semibold">
                                {{ $sale->sparepart->name ?? '-' }}
                            </span>

                        </td>

                        <td class="text-center">

                            <span class="badge bg-success rounded-pill px-3 py-2">
                                {{ $sale->qty }}
                            </span>

                        </td>

                        <td>

                            <span class="fw-bold text-success">
                                Rp {{ number_format($sale->total_price,0,',','.') }}
                            </span>

                        </td>

                        <td>

                            {{ $sale->created_at->format('d-m-Y') }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-5 text-muted">

                            <i class="bi bi-cart-x fs-1 d-block mb-2"></i>

                            Belum ada data penjualan sparepart

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection