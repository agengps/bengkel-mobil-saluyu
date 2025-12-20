@extends('layouts.customer')

@section('title', 'Layanan')

@section('content')
<h3>Layanan Bengkel</h3>
<div class="table-responsive mt-3">
    <table class="table table-striped table-bordered">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Jenis Layanan</th>
                <th>Deskripsi</th>
                <th>Harga Mulai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $service->name }}</td>
                <td>{{ $service->description }}</td>
                <td>Rp {{ number_format($service->start_price,0,',','.') }}</td>
                <td>
                    @auth
                        <a href="{{ route('customer.booking.create', $service->id) }}" class="btn btn-sm btn-primary">Booking Sekarang</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-warning">Login untuk Booking</a>
                    @endauth
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
