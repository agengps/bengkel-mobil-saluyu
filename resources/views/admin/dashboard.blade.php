@extends('layouts.admin')

@section('content')
<div class="container">
    <h4 class="mb-4">Dashboard Admin</h4>

    <div class="row">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6>Total Booking</h6>
                    <h3>{{ $totalBookings }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6>Menunggu</h6>
                    <h3>{{ $pendingBookings }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6>Disetujui</h6>
                    <h3>{{ $approvedBookings }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6>Selesai</h6>
                    <h3>{{ $finishedBookings }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
