@extends('layouts.admin')

@section('title', 'Laporan Penjualan Sparepart')

@section('content')
<div class="container-fluid">

    <h3 class="fw-bold mb-1">Laporan Penjualan Sparepart</h3>
    <p class="text-muted mb-4">
        Rekapitulasi pendapatan dari layanan dan sparepart
    </p>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Jenis Layanan</th>
                        <th>Total Transaksi</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-start">{{ $item->service_name }}</td>
                            <td>{{ $item->total_transaksi }}</td>
                            <td class="fw-bold">
                                Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-muted">
                                Data penjualan belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection
