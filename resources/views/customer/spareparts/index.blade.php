@extends('layouts.customer')

@section('title', 'Katalog Sparepart')

<h2>Katalog Sparepart</h2>

<div style="display:flex; gap:20px; flex-wrap:wrap">

@forelse($spareparts as $sparepart)
    <div style="
        border:1px solid #ccc;
        padding:15px;
        width:220px;
        border-radius:8px;
    ">

        {{-- GAMBAR --}}
        @if($sparepart->image)
            <img
                src="{{ asset('storage/' . $sparepart->image) }}"
                style="width:100%; height:150px; object-fit:cover; border-radius:5px;"
            >
        @endif

        <h4>{{ $sparepart->name }}</h4>

        <p style="font-size:14px">
            {{ $sparepart->deskripsi ?? 'Tidak ada deskripsi' }}
        </p>

        <strong>Rp {{ number_format($sparepart->harga) }}</strong><br>

        <small>Stok: {{ $sparepart->stok ?? 'Tidak diketahui' }}</small>

        <br><br>

        <a
            href="https://wa.me/628123456789?text={{ urlencode(
                'Halo Admin, saya ingin menanyakan sparepart:' .
                '\nNama: ' . $sparepart->name .
                '\nHarga: Rp ' . number_format($sparepart->harga)
            ) }}"
            target="_blank"
            style="
                display:block;
                text-align:center;
                background:#25D366;
                color:white;
                padding:8px;
                border-radius:5px;
                text-decoration:none;
            "
        >
            Pesan via WhatsApp
        </a>
    </div>
@empty
    <p>Sparepart belum tersedia.</p>
@endforelse

</div>
