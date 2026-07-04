@extends('layouts.customer')

@section('title', 'Riwayat Booking')

@section('content')

<div class="container my-5 pt-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Riwayat Booking Anda</h2>
        <p class="text-muted">Berikut riwayat layanan kendaraan Anda</p>
    </div>

    <form method="GET" class="row g-3 mb-4 justify-content-center">

        <div class="col-md-4">
            <input type="text" name="search" class="form-control form-control-lg" placeholder="Cari layanan / kendaraan / plat" value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select form-select-lg">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status')=='menunggu'?'selected':'' }}>Menunggu</option>
                <option value="diproses" {{ request('status')=='diproses'?'selected':'' }}>Diproses</option>
                <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>Selesai</option>
                <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
            </select>
        </div>

        <div class="col-md-2 d-grid">
            <button class="btn btn-danger btn-lg">Filter</button>
        </div>

        <div class="col-md-2 d-grid">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg">
                Reset
            </a>
        </div>

    </form>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">

            @if($bookings->isEmpty())
                <div class="text-center py-5">
                    <h5 class="text-muted">Belum ada riwayat booking</h5>
                    <a href="{{ route('customer.booking.create') }}" class="btn btn-danger mt-3">
                        Booking Sekarang
                    </a>
                </div>
            @else

            <div class="table-responsive">
                <table class="table align-middle mb-0 text-center">
                    <thead class="table-light">
                        <tr class="fw-semibold">
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kendaraan</th>
                            <th>Plat Nomor</th>
                            <th>Layanan</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($bookings as $booking)

                        @php
                            $statusMap = [
                                'menunggu' => ['label'=>'Menunggu','class'=>'warning text-dark'],
                                'diproses' => ['label'=>'Diproses','class'=>'primary'],
                                'selesai' => ['label'=>'Selesai','class'=>'success'],
                                'ditolak' => ['label'=>'Ditolak','class'=>'danger'],
                            ];
                            $status = $statusMap[$booking->status] ?? null;
                        @endphp

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $booking->booking_date
                                    ? \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>{{ $booking->vehicle_name }}</td>

                            <td class="fw-semibold">
                                {{ strtoupper($booking->plate_number) }}
                            </td>

                            <td>{{ optional($booking->service)->name ?? '-' }}</td>

                            <td>
                                @if($status)
                                    <span class="badge bg-{{ $status['class'] }} px-3 py-2">
                                        {{ $status['label'] }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ $booking->status }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($booking->status == 'ditolak')
                                    <small class="text-danger">
                                        {{ $booking->rejection_reason ?? '-' }}
                                    </small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('customer.bookings.show', $booking->id) }}"
                                   class="btn btn-sm btn-info">
                                    Detail
                                </a>
                            </td>

                        </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="p-3">
                {{ $bookings->withQueryString()->links() }}
            </div>

            @endif

        </div>
    </div>

</div>

@endsection