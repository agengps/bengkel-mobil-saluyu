@extends('layouts.customer')

@section('title', 'Riwayat Booking')

@section('content')
<div class="container my-5 pt-5">

    {{-- JUDUL --}}
    <div class="text-center mb-4">
        <h2 class="fw-bold">Riwayat Booking Anda</h2>
        <p class="text-muted">Berikut riwayat layanan kendaraan Anda</p>
    </div>

    {{-- BAR ATAS --}}
    <div class="row align-items-center mb-3">
        <div class="col-md-6 mb-2 mb-md-0">
            <input type="text"
                   class="form-control"
                   placeholder="Cari layanan / kendaraan / plat"
                   disabled>
           
        </div>
        <div class="col-md-6 text-md-end">
            <a href="{{ url()->previous() }}"
               class="btn btn-outline-secondary">
                Kembali
            </a>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">

            @if($bookings->isEmpty())
                <div class="alert alert-warning text-center mb-0">
                    Anda belum memiliki riwayat booking
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center mb-0">
                        <thead class="table-danger">
                            <tr>
                                <th width="50">No</th>
                                <th>Tanggal</th>
                                <th>Nama Pemilik</th>
                                <th>Kendaraan</th>
                                <th>Nomor Kontak</th>
                                <th>No Plat</th>
                                <th>Layanan</th>
                                <th>Status Servis</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bookings as $booking)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $booking->booking_date->format('d/m/Y') }}
                                </td>

                                <td>{{ $booking->user->name ?? '-' }}</td>

                                <td>{{ $booking->vehicle_name }}</td>

                                <td>{{ $booking->phone_number }}</td>

                                <td class="fw-semibold">
                                    {{ $booking->plate_number }}
                                </td>

                                <td>{{ $booking->service->name ?? '-' }}</td>

                                {{-- STATUS --}}
                                <td>
                                    @if($booking->isMenunggu())
                                        <span class="badge bg-warning text-dark px-3 py-2">
                                            Menunggu
                                        </span>

                                    @elseif($booking->status === \App\Models\Booking::STATUS_DISETUJUI)
                                        <span class="badge bg-primary px-3 py-2">
                                            Disetujui
                                        </span>

                                    @elseif($booking->isSelesai())
                                        <span class="badge bg-success px-3 py-2">
                                            Selesai
                                        </span>

                                    @else
                                        <span class="badge bg-danger px-3 py-2">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                {{-- KETERANGAN --}}
                                <td>
                                    @if($booking->isDitolak())
                                        <span class="text-danger small">
                                            {{ $booking->rejection_reason }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
