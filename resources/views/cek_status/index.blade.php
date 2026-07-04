@extends('layouts.customer')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">

                    <h3 class="text-center fw-bold mb-2">
                        Cek Status Kendaraan
                    </h3>
                    <p class="text-center text-muted mb-4">
                        Masukkan plat nomor untuk melihat status servis
                    </p>

                    @if(session('error'))
                        <div class="alert alert-danger text-center">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('cek-status.proses') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Plat Nomor Kendaraan
                            </label>

                            <input
                                type="text" name="plate_number" class="form-control form-control-lg @error('plate_number') is-invalid @enderror" placeholder="Contoh: B 1234 XYZ" value="{{ old('plate_number') }}" required
                            >

                            @error('plate_number')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg w-100 mb-2">
                            <i class="bi bi-search me-1"></i>
                            Cek Status
                        </button>

                        <a href="{{ url('/') }}" class="btn btn-outline-secondary w-100">
                            Kembali
                        </a>
                    </form>

                    {{-- RESULT --}}
                    @isset($booking)
                        <hr class="my-4">

                        <h5 class="fw-bold mb-3">Informasi Servis</h5>

                        <table class="table table-borderless">
                            <tr>
                                <td width="40%">Nama Pemilik</td>
                                <td>: {{ $booking->user->name ?? '-' }}</td>
                            </tr>

                            <tr>
                                <td>Nama Kendaraan</td>
                                <td>: {{ $booking->vehicle_name }}</td>
                            </tr>

                            <tr>
                                <td>Plat Nomor</td>
                                <td>: {{ $booking->plate_number }}</td>
                            </tr>

                            <tr>
                                <td>Layanan</td>
                                <td>: {{ $booking->service->name ?? '-' }}</td>
                            </tr>

                            <tr>
                                <td>Tanggal Booking</td>
                                <td>: {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</td>
                            </tr>

                            <tr>
                                <td>Status</td>
                                <td>:
                                    @php
                                        $statusMap = [
                                            'menunggu' => ['label' => 'Menunggu Konfirmasi', 'class' => 'warning text-dark'],
                                            'disetujui' => ['label' => 'Dalam Pengerjaan', 'class' => 'info'],
                                            'selesai' => ['label' => 'Selesai', 'class' => 'success'],
                                            'ditolak' => ['label' => 'Ditolak', 'class' => 'danger'],
                                        ];
                                        $status = $statusMap[$booking->status] ?? null;
                                    @endphp

                                    @if($status)
                                        <span class="badge bg-{{ $status['class'] }}">
                                            {{ $status['label'] }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        @if($booking->status == 'ditolak')
                            <div class="alert alert-danger">
                                <strong>Alasan Penolakan:</strong><br>
                                {{ $booking->rejection_reason ?? '-' }}
                            </div>
                        @endif
                    @endisset

                </div>
            </div>

        </div>
    </div>
</div>
@endsection