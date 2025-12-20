@extends('layouts.customer')

@section('title', 'Sparepart')

@section('content')
<h3>Daftar Sparepart</h3>
<div class="row mt-3">
    @foreach($spareparts as $part)
    <div class="col-md-4 mb-3">
        <div class="card h-100">
            <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="{{ $part->name }}">
            <div class="card-body">
                <h5 class="card-title">{{ $part->name }}</h5>
                <p class="card-text">{{ $part->description }}</p>
                <p class="card-text"><strong>Harga:</strong> Rp {{ number_format($part->price,0,',','.') }}</p>
                <p class="card-text"><strong>Stok:</strong> {{ $part->stock ?? 'Tidak tersedia' }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
