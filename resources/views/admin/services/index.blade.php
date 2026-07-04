@extends('layouts.admin')

@section('content')

<div class="container-fluid py-3">

    <div class="bg-primary text-white rounded-4 shadow-sm p-4 mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">Manajemen Layanan</h2>
            <p class="mb-0">Kelola data layanan bengkel</p>
        </div>

        <a href="{{ route('admin.services.create') }}"
           class="btn btn-light text-primary fw-semibold px-4">
            <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success rounded-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">

            <form method="GET" action="">
                <div class="row">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control rounded-3" placeholder="Cari nama layanan..." value="{{ request('search') }}">
                    </div>
                </div>
            </form>

        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead style="background:#f8fafc;">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="py-3">Nama Layanan</th>
                        <th class="py-3">Harga Mulai</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($services as $service)

                    <tr class="border-top">

                        <td class="px-4 fw-semibold">
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            <div class="fw-semibold text-dark">
                                {{ $service->name }}
                            </div>
                        </td>

                        <td>
                            <span class="fw-semibold">
                                Rp {{ number_format($service->start_price,0,',','.') }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge rounded-pill px-3 py-2 bg-{{ $service->is_active ? 'success' : 'secondary' }}">
                                {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>

                        <td class="text-center">

                            <div class="d-flex justify-content-center gap-1">

                                <form action="{{ route('admin.services.up', $service) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-sm btn-light border"
                                            {{ $loop->first ? 'disabled' : '' }}>
                                        ⬆
                                    </button>
                                </form>

                                <form action="{{ route('admin.services.down', $service) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-sm btn-light border"
                                            {{ $loop->last ? 'disabled' : '' }}>
                                        ⬇
                                    </button>
                                </form>

                                <a href="{{ route('admin.services.edit', $service) }}"
                                   class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">

                                        <i class="bi bi-trash"></i>

                                        Hapus
                                    </button>
                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            Data layanan belum tersedia
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
document.querySelectorAll('.delete-form').forEach(form => {

    form.addEventListener('submit', function(e) {

        e.preventDefault();

        Swal.fire({
            title: 'Hapus Booking?',
            text: 'Data booking yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            backdrop: true
        }).then((result) => {

            if (result.isConfirmed) {

                form.submit();

            }

        });

    });

});
</script>

@endsection