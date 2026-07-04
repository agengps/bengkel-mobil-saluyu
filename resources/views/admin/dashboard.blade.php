@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Dashboard Admin</h4>
        <p class="text-muted mb-0">Ringkasan aktivitas bengkel</p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-calendar-check fs-3 text-primary"></i>
                    <h6 class="mt-2">Total Booking</h6>
                    <h3 class="fw-bold">{{ $totalBookings }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-hourglass-split fs-3 text-warning"></i>
                    <h6 class="mt-2">Menunggu</h6>
                    <h3 class="fw-bold">{{ $pendingBookings }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-check-circle fs-3 text-success"></i>
                    <h6 class="mt-2">Disetujui</h6>
                    <h3 class="fw-bold">{{ $approvedBookings }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <i class="bi bi-flag fs-3 text-danger"></i>
                    <h6 class="mt-2">Selesai</h6>
                    <h3 class="fw-bold">{{ $finishedBookings }}</h3>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4">

        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Layanan Terpopuler</h6>
                    <canvas id="serviceChart" height="160"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Sparepart Stok Terendah</h6>
                    <canvas id="sparepartChart" height="160"></canvas>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const serviceLabels = @json($serviceLabels ?? []);
    const serviceData   = @json($serviceTotals ?? []);

    const sparepartLabels = @json($sparepartLabels ?? []);
    const sparepartData   = @json($sparepartTotals ?? []);

    if (serviceLabels.length > 0) {
        new Chart(document.getElementById('serviceChart'), {
            type: 'bar',
            data: {
                labels: serviceLabels,
                datasets: [{
                    data: serviceData,
                    backgroundColor: 'rgba(59,130,246,0.7)',
                    borderRadius: 6
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true }
                }
            }
        });
    }

    if (sparepartLabels.length > 0) {
        new Chart(document.getElementById('sparepartChart'), {
            type: 'bar',
            data: {
                labels: sparepartLabels,
                datasets: [{
                    data: sparepartData,
                    backgroundColor: 'rgba(239,68,68,0.7)',
                    borderRadius: 6
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah Stok'
                        }
                    }
                }
            }
        });
    }
</script>
@endpush