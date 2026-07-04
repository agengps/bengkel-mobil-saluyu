@extends('layouts.admin')

@section('content')
<h4 class="mb-4 fw-bold text-center">Daftar Tugas Mekanik</h4>

<div class="table-responsive">
<table class="table table-bordered align-middle">
    <thead class="table-primary text-center">
        <tr>
            <th>No</th>
            <th>Nama Mekanik</th>
            <th>Nama Customer</th>
            <th>Kendaraan</th>
            <th>Layanan</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Pengerjaan</th>
        </tr>
    </thead>

    <tbody>
        @forelse($tasks as $task)
        <tr>
           
            <td class="text-center">{{ $loop->iteration }}</td>

            
            <td class="text-center">
                {{ $task->mechanicAssignment->mechanic->name ?? 'Belum Ditugaskan' }}
            </td>

            <td>{{ $task->user->name ?? '-' }}</td>

            <td>{{ $task->vehicle_name ?? '-' }}</td>

            <td>{{ $task->service->name ?? '-' }}</td>

            <td class="text-center">
                @if($task->status === 'menunggu')
                    <span class="badge bg-warning text-dark">Menunggu</span>

                @elseif($task->status === 'disetujui')
                    <span class="badge bg-info">Disetujui</span>

                @elseif($task->status === 'diproses')
                    <span class="badge bg-primary">Diproses</span>

                @elseif($task->status === 'selesai')
                    <span class="badge bg-success">Selesai</span>

                @elseif($task->status === 'ditolak')
                    <span class="badge bg-danger">Ditolak</span>

                @else
                    <span class="badge bg-secondary">Unknown</span>
                @endif
            </td>

            <td class="text-center">
                {{ $task->booking_date ? $task->booking_date->format('d M Y H:i') : '-' }}
            </td>

            <td class="text-center">

                @if($task->mechanicAssignment)

                    @if($task->status === 'diproses')
                        <span class="badge bg-primary">Sedang Dikerjakan</span>

                    @elseif($task->status === 'selesai')
                        <span class="badge bg-success">Selesai</span>

                    @else
                        <span class="badge bg-success">Sudah Ditugaskan</span>
                    @endif

                @else
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-primary">
                        Tugaskan Mekanik
                    </a>
                @endif

            </td>
        </tr>

        @empty
        <tr>
            <td colspan="8" class="text-center text-muted">
                Tidak ada tugas mekanik
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection