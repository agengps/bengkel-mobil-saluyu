@extends('layouts.admin')

@section('content')
<h4 class="mb-4 fw-bold text-center">Daftar Tugas Mekanik</h4>

<div class="table-responsive">
<table class="table table-bordered align-middle">
    <thead class="table-primary text-center">
        <tr>
            <th>No</th>
            <th>Nama Mekanik</th>
            <th>Nama Pemilik</th>
            <th>Kendaraan</th>
            <th>Jenis Permintaan</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Pengerjaan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tasks as $task)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>

            {{-- Nama Mekanik --}}
            <td>
                @if($task->mechanicAssignment)
                    {{ $task->mechanicAssignment->mechanic->name }}
                @else
                    <span class="badge bg-secondary">Belum Ditugaskan</span>
                @endif
            </td>

            {{-- Pemilik --}}
            <td>{{ $task->user->name }}</td>

            {{-- Kendaraan --}}
            <td>{{ $task->vehicle_name }}</td>

            {{-- Jenis --}}
            <td>{{ ucfirst($task->pickup_type ?? 'Drop Off') }}</td>

            {{-- Status --}}
            <td class="text-center">
                @if($task->status == 'menunggu')
                    <span class="badge bg-warning text-dark">Menunggu</span>
                @elseif($task->status == 'disetujui')
                    <span class="badge bg-info">Dikonfirmasi</span>
                @endif
            </td>

            {{-- Tanggal --}}
            <td class="text-center">
                {{ \Carbon\Carbon::parse($task->booking_date)->format('d M Y') }}
            </td>

            {{-- Pengerjaan --}}
            <td class="text-center">
                @if($task->mechanicAssignment)
                    <span class="badge bg-success">Sudah Ditugaskan</span>
                @else
                    <a href="{{ route('admin.bookings.index') }}" 
                       class="btn btn-sm btn-primary">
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
