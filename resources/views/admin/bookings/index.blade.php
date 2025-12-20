@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4 fw-bold">Data Booking Customer</h4>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>No</th>
                    <th>Customer</th>
                    <th>Layanan</th>
                    <th>Kendaraan</th>
                    <th>Nomor Kontak</th>
                    <th>No Plat</th>
                    <th>Keluhan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Mekanik</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>{{ $booking->user->name ?? '-' }}</td>

                    <td>{{ $booking->service->name ?? '-' }}</td>

                    <td>{{ $booking->vehicle_name }}</td>

                    <td>{{ $booking->phone_number ?? '-' }}</td>

                    <td class="fw-semibold">{{ $booking->plate_number }}</td>

                    <td>{{ $booking->complaint ?? '-' }}</td>

                    <td>
                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('d-m-Y') }}
                    </td>

                    {{-- STATUS --}}
                    <td class="text-center">
                        @if($booking->status === 'menunggu')
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        @elseif($booking->status === 'disetujui')
                            <span class="badge bg-primary">Disetujui</span>
                        @elseif($booking->status === 'selesai')
                            <span class="badge bg-success">Selesai</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>

                    {{-- MEKANIK --}}
                    <td class="text-center">
                        @if($booking->mechanicAssignment)
                            <span class="badge bg-info">
                                {{ $booking->mechanicAssignment->mechanic->name }}
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                Belum ditugaskan
                            </span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td class="text-center" style="min-width:200px">

                        {{-- STATUS MENUNGGU --}}
                        @if($booking->status === 'menunggu')

                            <form action="{{ route('admin.bookings.approve', $booking->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-success btn-sm mb-1 w-100">
                                    Setujui
                                </button>
                            </form>

                            <button class="btn btn-danger btn-sm w-100"
                                    onclick="rejectBooking({{ $booking->id }})">
                                Tolak
                            </button>

                        {{-- STATUS DISETUJUI --}}
                        @elseif($booking->status === 'disetujui')

                            {{-- JIKA BELUM ADA MEKANIK --}}
                            @if(!$booking->mechanicAssignment)
                                <form action="{{ route('admin.bookings.assignMechanic', $booking->id) }}"
                                      method="POST" class="mb-1">
                                    @csrf

                                    <select name="mechanic_id"
                                            class="form-select form-select-sm"
                                            required>
                                        <option value="">-- Pilih Mekanik --</option>
                                        @foreach($mechanics as $mechanic)
                                            <option value="{{ $mechanic->id }}">
                                                {{ $mechanic->name }} ({{ $mechanic->skill }})
                                            </option>
                                        @endforeach
                                    </select>

                                    <button class="btn btn-primary btn-sm mt-1 w-100">
                                        Simpan Mekanik
                                    </button>
                                </form>
                            @else
                                <span class="text-muted">-</span>
                            @endif

                            {{-- SELESAI --}}
                            <form action="{{ route('admin.bookings.finish', $booking->id) }}"
                                  method="POST" class="mt-1">
                                @csrf
                                <button class="btn btn-secondary btn-sm w-100">
                                    Selesai
                                </button>
                            </form>

                        {{-- STATUS SELESAI / DITOLAK --}}
                        @else
                            <span class="text-muted">-</span>
                        @endif

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center text-muted">
                        Belum ada data booking
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- SCRIPT TOLAK BOOKING --}}
<script>
function rejectBooking(id) {
    const reason = prompt("Masukkan alasan penolakan:");

    if (!reason) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/admin/bookings/${id}/reject`;

    form.innerHTML = `
        <input type="hidden" name="_token" value="{{ csrf_token() }}">
        <input type="hidden" name="rejection_reason" value="${reason}">
    `;

    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection
