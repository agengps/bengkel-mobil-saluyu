@extends('layouts.admin')

@section('title', 'Laporan Penggunaan Sparepart')

@section('content')

<div class="container-fluid">

    <h3 class="fw-bold mb-1">
        Laporan Penggunaan Sparepart
    </h3>

    <p class="text-muted mb-4">
        Ringkasan penggunaan sparepart per booking
    </p>

    <div class="card shadow-sm">
        <div class="card-body">

            @php
                $groupedUsages = $usages->groupBy('booking_id');
            @endphp

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-primary text-center">
                        <tr>
                            <th width="60">No</th>
                            <th>Customer</th>
                            <th>Kendaraan</th>
                            <th>Sparepart Digunakan</th>
                            <th width="120">Total Qty</th>
                            <th width="180">Total Harga</th>
                            <th width="130">Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($groupedUsages as $bookingId => $items)

                        @php
                            $booking = optional($items->first())->booking;

                            $totalQty = $items->sum('qty');

                            $totalHarga = $items->sum('subtotal');
                        @endphp

                        <tr>

                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $booking->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ $booking->vehicle_name ?? '-' }}
                            </td>

                            <td>

                                @foreach($items as $item)

                                    <span class="badge bg-primary me-1 mb-1 p-2">

                                        {{ $item->sparepart->name }}
                                        ({{ $item->qty }})

                                    </span>

                                @endforeach

                            </td>

                            <td class="text-center">
                                {{ $totalQty }}
                            </td>

                            <td>
                                Rp {{ number_format($totalHarga,0,',','.') }}
                            </td>

                            <td>
                                {{ optional($booking->created_at)->format('d-m-Y') }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="text-center text-muted py-4">

                                Belum ada data penggunaan sparepart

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