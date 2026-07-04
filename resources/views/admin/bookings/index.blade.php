@extends('layouts.admin')

@section('content')

<style>

    body{
        background:#f4f7fb;
    }

    .modern-card{
        border:none;
        border-radius:18px;
        overflow:hidden;
        box-shadow:0 4px 15px rgba(0,0,0,0.08);
    }

    .modern-table{
        margin:0;
        width: 100%;
    }

    .table-responsive{
        overflow-x: auto;
    }

    .modern-table thead{
        background:linear-gradient(135deg,#0d6efd,#0047b3);
        color:white;
    }

    .modern-table thead th{
        border:none;
        padding:16px 12px;
        font-size:14px;
        white-space:nowrap;
        font-weight:600;
        text-align:center;
    }

    .modern-table tbody td{
        vertical-align:middle;
        padding:14px 10px;
        border-color:#eef2f7;
        font-size:14px;
        background:white;
    }

    .modern-table tbody tr:hover{
        background:#f0f7ff;
    }

    .badge-plat{
        background:#0d6efd;
        padding:8px 12px;
        border-radius:10px;
        font-size:12px;
        color:white;
    }

    .search-box{
        border-radius:12px;
        height:48px;
        border:1px solid #dbe5f1;
    }

    .btn{
        border-radius:10px !important;
        font-weight:500;
    }

    .form-select,
    .form-control{
        border-radius:10px;
        border:1px solid #dbe5f1;
    }

    .total-box{
        background:#eef6ff;
        border-radius:12px;
        padding:10px;
        text-align:center;
    }

    .total-price{
        color:#0d6efd;
        font-size:20px;
        font-weight:700;
    }

    .img-bukti{
        width:70px;
        height:70px;
        object-fit:cover;
        border-radius:12px;
        border:2px solid #0d6efd22;
    }

    .customer-name{
        color:#0d6efd;
        font-weight:700;
    }

    .card-header-modern{
        background:linear-gradient(135deg,#0d6efd,#0047b3);
        color:white;
        padding:20px;
    }

    .booking-badge{
        background:white;
        color:#0d6efd;
        font-size:14px;
        padding:10px 15px;
        border-radius:12px;
        font-weight:700;
    }

    textarea{
        resize:none;
    }

    .aksi-btn{
        min-width:100px;
    }

    .mechanic-select{
        min-width:180px;
    }

    .status-select{
        min-width:160px;
    }

    .payment-select{
        min-width:160px;
    }

    .status-badge{
    padding:8px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
    }

    .status-menunggu{
    background:#fff3cd;
    color:#856404;
    }

    .status-diproses{
    background:#cfe2ff;
    color:#084298;
    }

    .status-selesai{
    background:#d1e7dd;
    color:#0f5132;
    }

    .status-ditolak{
    background:#f8d7da;
    color:#842029;
    }

    .payment-lunas{
    background:#d1e7dd;
    color:#0f5132;
    }

    .payment-pending{
    background:#fff3cd;
    color:#856404;
    }

    .payment-belum{
    background:#e2e3e5;
    color:#41464b;
    }

    @media (max-width:768px){

    .card-header-modern{
        display:block;
        text-align:center;

    }

    .booking-badge{
        margin-top:15px;
        display:inline-block;

    }

    .search-box{
        margin-bottom:15px;

    }

    .modern-table{
        font-size:12px;

    }

    .modern-table th,
    .modern-table td{

        padding:10px 8px;

    }

}

</style>

<div class="container-fluid py-3">

    <div class="card modern-card mb-4">

        <div class="card-header-modern d-flex justify-content-between align-items-center">

            <div>

                <h3 class="mb-1 fw-bold">
                    Data Booking Customer
                </h3>

                <small>
                    Kelola data booking dan pembayaran customer
                </small>

            </div>

            <span class="booking-badge">
                Total : {{ $bookings->count() }} Booking
            </span>

        </div>

    </div>

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0">

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0">

            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    <div class="card modern-card mb-4">

        <div class="card-body">

            <div class="row">

                <div class="col-md-5">

                    <input type="text" id="searchInput" class="form-control search-box" placeholder="Cari customer / kendaraan / plat nomor...">

                </div>

            </div>

        </div>

    </div>

    <div class="card modern-card">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table modern-table align-middle mb-0">

                    <thead>

                        <tr>

                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Customer</th>
                            <th>Layanan</th>
                            <th>Kendaraan</th>
                            <th>No Plat</th>
                            <th>Status</th>
                            <th>Verifikasi Pembayaran</th>
                            <th>Mekanik</th>
                            <th>Biaya</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody id="tableBody">

                    @forelse($bookings as $booking)

                        @php
                            $sparepartTotal = $booking->spareparts->sum('subtotal');
                        @endphp

                        <tr data-sparepart-total="{{ $sparepartTotal }}">

                            <td class="text-center">
                                <strong>{{ $loop->iteration }}</strong>
                            </td>

                            <td class="text-center">

                                {{ $booking->booking_date ? \Carbon\Carbon::parse($booking->booking_date)->format('d/m/Y') : '-' }}

                            </td>

                            <td>

                                <div class="customer-name">
                                    {{ $booking->user->name ?? '-' }}
                                </div>

                            </td>

                            <td>

                                {{ $booking->service->name ?? '-' }}

                            </td>

                            <td>

                                {{ $booking->vehicle_name }}

                            </td>

                            <td class="text-center">

                                <span class="badge badge-plat">
                                    {{ strtoupper($booking->plate_number) }}
                                </span>

                            </td>

                            <td>

                                <form method="POST" action="{{ route('admin.bookings.updateStatus', $booking->id) }}">

                                    @csrf
                                    @method('PUT')

                                    <select name="status" class="form-select form-select-sm status-select" onchange="this.form.submit()">

                                        @foreach(['menunggu','diproses','selesai','ditolak'] as $s)

                                            <option value="{{ $s }}"
                                                {{ $booking->status == $s ? 'selected' : '' }}>

                                                {{ ucfirst($s) }}

                                            </option>

                                        @endforeach

                                    </select>

                                </form>

                            </td>

                            <td class="text-center">

                                @switch($booking->payment_status)

                                    @case('lunas')

                                        <span class="badge bg-success">
                                            Lunas
                                        </span>

                                    @break

                                    @case('pending')

                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>

                                    @case('gagal')

                                        <span class="badge bg-danger">
                                            Gagal
                                        </span>

                                    @break

                                    @default

                                        <span class="badge bg-secondary">
                                                Belum Bayar
                                        </span>

                                    @endswitch
                            </td>

                            <td>

                                <form method="POST" action="{{ route('admin.bookings.assignMechanic', $booking->id) }}">

                                    @csrf

                                    <select name="mechanic_id" class="form-select form-select-sm mechanic-select" onchange="this.form.submit()">

                                        <option value="">
                                            -- pilih mekanik --
                                        </option>

                                        @foreach($mechanics as $m)

                                            <option value="{{ $m->id }}"
                                                {{ optional($booking->mechanicAssignment)->mechanic_id == $m->id ? 'selected' : '' }}>

                                                {{ $m->name }}

                                            </option>

                                        @endforeach

                                    </select>

                                </form>

                            </td>

                            <td style="min-width:350px;">

                                <form method="POST" action="{{ route('admin.bookings.updatePrice', $booking->id) }}">

                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">

                                        <small class="fw-semibold d-block mb-1">
                                            Biaya Jasa
                                        </small>

                                        <input type="text" name="service_price" value="{{ number_format($booking->service_price ?? 0,0,',','.') }}" class="form-control form-control-sm service-price">

                                    </div>

                                    <div class="mb-3">

                                        <small class="fw-semibold d-block mb-1">
                                            Sparepart Digunakan
                                        </small>

                                        <div class="border rounded-3 p-2 bg-light">

                                            @forelse($booking->spareparts as $item)

                                                <div class="d-flex justify-content-between align-items-center mb-2">

                                                    <span class="badge bg-primary">

                                                        {{ $item->sparepart->name ?? '-' }}
                                                        x{{ $item->qty }}

                                                    </span>

                                                    <strong>

                                                        Rp {{ number_format($item->subtotal,0,',','.') }}

                                                    </strong>

                                                </div>

                                            @empty

                                                <div class="text-muted small">
                                                    Tidak ada sparepart
                                                </div>

                                            @endforelse

                                        </div>

                                    </div>

                                    <div class="total-box mb-2">

                                        <small class="d-block text-muted">
                                            Grand Total
                                        </small>

                                        <div class="total-price total-text">

                                            Rp {{ number_format(($booking->service_price ?? 0) + $sparepartTotal,0,',','.') }}

                                        </div>

                                    </div>

                                    <button class="btn btn-primary btn-sm w-100">

                                        Simpan Jasa

                                    </button>

                                </form>

                            </td>

                            <td style="min-width:250px;">

                                <form method="POST" action="{{ route('admin.bookings.updateKeterangan', $booking->id) }}">

                                    @csrf
                                    @method('PUT')

                                    <textarea name="keterangan" rows="3" class="form-control form-control-sm">{{ $booking->keterangan }}</textarea>

                                    <button class="btn btn-secondary btn-sm w-100 mt-2">

                                        Simpan

                                    </button>

                                </form>

                            </td>

                            <td>

                                <div class="d-grid gap-2">

                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn btn-info btn-sm text-white aksi-btn">

                                        Detail

                                    </a>

                                    <a href="{{ route('invoice.print', $booking->id) }}" target="_blank" class="btn btn-dark btn-sm aksi-btn">

                                        Invoice

                                    </a>

                                    <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST" class="delete-form">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm aksi-btn w-100">

                                            Hapus

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="13" class="text-center text-muted py-5">

                                Tidak ada data booking

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>

document.getElementById('searchInput')
.addEventListener('keyup', function () {

    let keyword = this.value.toLowerCase();

    document.querySelectorAll('#tableBody tr')
    .forEach(row => {

        row.style.display =
            row.innerText.toLowerCase().includes(keyword)
            ? ''
            : 'none';

    });

});

</script>

<script>

document.querySelectorAll('#tableBody tr')
.forEach(row => {

    const jasa = row.querySelector('.service-price');
    const totalText = row.querySelector('.total-text');

    if(!jasa || !totalText){
        return;
    }

    const sparepartTotal =
        parseInt(row.dataset.sparepartTotal || 0);

    function hitungTotal() {

       let jasaValue = jasa.value.replace(/\./g,'');

       jasaValue = parseInt(jasaValue) || 0;

       const total =
       jasaValue + sparepartTotal;

       totalText.innerText =
       'Rp ' + total.toLocaleString('id-ID');'

       

    }

    jasa.addEventListener('keyup', hitungTotal);

    jasa.addEventListener('change', hitungTotal);

    hitungTotal();

});

</script>

<script>

document.querySelectorAll('.delete-form')
.forEach(form => {

    form.addEventListener('submit', function(e) {

        e.preventDefault();

        Swal.fire({

            title: 'Hapus Booking?',

            text: 'Data booking tidak bisa dikembalikan.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#dc3545',

            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Ya, Hapus',

            cancelButtonText: 'Batal'

        }).then((result) => {

            if (result.isConfirmed) {

                form.submit();

            }

        });

    });

});

</script>

<script>

document.querySelectorAll('.service-price').forEach(function(input){

    input.addEventListener('input', function(){

        let angka = this.value.replace(/\D/g,'');

        this.value = new Intl.NumberFormat('id-ID')
            .format(angka);

    });

});

</script>

@endsection