@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h2 class="mb-3">Laporan Data Layanan</h2>
    <p class="text-muted">Daftar layanan yang tersedia di bengkel</p>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover text-center">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Layanan</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $service->name }}</td>
                            <td>Rp {{ number_format($service->price) }}</td>
                            <td>
                                <span class="badge bg-success">
                                    {{ ucfirst($service->status) }}
                                </span>
                            </td>
                            <td>{{ $service->created_at->format('d-m-Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Data layanan belum tersedia</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection
