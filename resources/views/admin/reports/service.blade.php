@extends('layouts.admin')

@section('title', 'Laporan Layanan')

@section('content')
<div class="container-fluid">

    <h3 class="fw-bold mb-1">Laporan Layanan</h3>
    <p class="text-muted mb-4">Rekap penggunaan layanan bengkel</p>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Layanan</th>
                        <th>Jumlah Booking</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $service->service_name }}</td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $service->total_booking }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">Data laporan layanan belum tersedia</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection
