@extends('layouts.admin')

@section('title', 'Laporan Sparepart')

@section('content')
<div class="container-fluid">

    <h3 class="fw-bold mb-1">Laporan Sparepart</h3>
    <p class="text-muted mb-4">Data stok dan harga sparepart bengkel</p>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Sparepart</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Tanggal Ditambahkan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($spareparts as $sparepart)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-start">{{ $sparepart->name }}</td>
                            <td>{{ $sparepart->stock }}</td>
                            <td>Rp {{ number_format($sparepart->price, 0, ',', '.') }}</td>
                            <td>
                                @if ($sparepart->stock > 0)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>
                            <td>{{ $sparepart->created_at->format('d-m-Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Data sparepart belum tersedia</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection
