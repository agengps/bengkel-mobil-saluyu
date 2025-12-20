@extends('layouts.customer')

@section('content')
<div class="container py-5">

    <!-- Card -->
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm rounded-4 border-0">
                <div class="card-body p-4">

                    <h3 class="text-center mb-4 fw-bold">
                        Cek Status Kendaraan
                    </h3>

                    <form action="{{ route('cek-status.proses') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Plat Nomor Kendaraan
                            </label>
                            <input
                                type="text"
                                name="plate_number"
                                class="form-control form-control-lg"
                                placeholder="Contoh: B 1234 XYZ"
                                required
                            >
                        </div>

                        <!-- Tombol Cek Status -->
                        <button type="submit" class="btn btn-danger btn-lg w-100 mb-3">
                            Cek Status
                        </button>

                        <!-- Tombol Kembali (di bawah) -->
                        <a href="{{ url('/') }}" class="btn btn-outline-secondary w-100">
                            Kembali
                        </a>
                    </form>

                    {{-- HASIL --}}
                    @isset($booking)
                        <hr class="my-4">

                        <h5 class="fw-bold mb-3">Informasi Servis</h5>

                        <table class="table table-borderless">
                            <tr>
                                <td width="40%">Nama Kendaraan</td>
                                <td>: {{ $booking->vehicle_name }}</td>
                            </tr>
                            <tr>
                                <td>Plat Nomor</td>
                                <td>: {{ $booking->plate_number }}</td>
                            </tr>
                            <tr>
                                <td>Layanan</td>
                                <td>: {{ $booking->service->service_name }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Booking</td>
                                <td>: {{ $booking->booking_date }}</td>
                            </tr>
                            <tr>
                                <td>Status</td>
                                <td>:
                                    @if($booking->status == 'menunggu')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu Konfirmasi
                                        </span>
                                    @elseif($booking->status == 'disetujui')
                                        <span class="badge bg-info">
                                            Dalam Pengerjaan
                                        </span>
                                    @elseif($booking->status == 'selesai')
                                        <span class="badge bg-success">
                                            Selesai
                                        </span>
                                    @elseif($booking->status == 'ditolak')
                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        @if($booking->status == 'ditolak')
                            <div class="alert alert-danger">
                                <strong>Alasan Penolakan:</strong><br>
                                {{ $booking->rejection_reason }}
                            </div>
                        @endif
                    @endisset

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
