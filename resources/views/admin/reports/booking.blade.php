@extends('layouts.admin')

@section('title', 'Laporan Booking')

@section('content')
<div class="container-fluid">

    <h3 class="fw-bold mb-1">Laporan Booking</h3>
    <p class="text-muted mb-4">Data booking layanan bengkel</p>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>No</th>
                        <th>Customer</th>
                        <th>Layanan</th>
                        <th>Kendaraan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $booking->user->name }}</td>
                            <td>{{ $booking->service->name }}</td>
                            <td>{{ $booking->vehicle_name }}</td>
                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}
                            </td>

                            {{-- STATUS --}}
                            <td class="text-center">
                                @if ($booking->status === 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @elseif ($booking->status === 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @elseif ($booking->status === 'disetujui')
                                    <span class="badge bg-primary">Disetujui</span>
                                @else
                                    <span class="badge bg-secondary">Menunggu</span>
                                @endif
                            </td>

                            {{-- KETERANGAN --}}
                            <td>
                                @if ($booking->status === 'ditolak')
                                    {{ $booking->rejection_reason ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Data booking belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection
