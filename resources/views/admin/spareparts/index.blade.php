@extends('layouts.admin')

@section('title', 'Data Sparepart')

@section('content')

<div class="container-fluid py-3">

    <div class="bg-primary text-white rounded-4 shadow-sm p-4 mb-4 d-flex justify-content-between align-items-center">

        <div>
            <h2 class="fw-bold mb-1">Manajemen Sparepart</h2>
            <p class="mb-0">
                Kelola data sparepart bengkel
            </p>
        </div>

        <a href="{{ route('admin.spareparts.create') }}" class="btn btn-light text-primary fw-semibold px-4">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Sparepart
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">

            <form method="GET" action="">
                <div class="row">
                    <div class="col-md-5">

                        <input type="text" name="search" class="form-control rounded-3" placeholder="Cari nama sparepart..." value="{{ request('search') }}">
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
                        <th class="py-3 text-center">Gambar</th>
                        <th class="py-3">Nama Sparepart</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3 text-center">Stok</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 text-center">Urutan</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($spareparts as $item)

                    <tr class="border-top">

                        <td class="px-4 fw-semibold">
                            {{ $loop->iteration }}
                        </td>
                        <td class="text-center">

                            @if ($item->image)

                                <img src="{{ asset('storage/'.$item->image) }}" width="65" height="65" class="rounded-3 border object-fit-cover" loading="lazy">

                            @else

                                <div class="text-muted small">
                                    Tidak ada gambar
                                </div>

                            @endif

                        </td>

                        <td>

                            <div class="fw-semibold text-dark mb-1">
                                {{ $item->name }}
                            </div>

                            <small class="text-muted">
                                {{ \Illuminate\Support\Str::limit($item->description, 60) }}
                            </small>

                        </td>

                        <td>
                            <span class="fw-semibold">
                                Rp {{ number_format($item->price,0,',','.') }}
                            </span>
                        </td>

                        <td class="text-center">

                            <span class="badge bg-info rounded-pill px-3 py-2">
                                {{ $item->stock }}
                            </span>

                        </td>

                        <td class="text-center">

                            <span class="badge rounded-pill px-3 py-2 bg-{{ $item->is_active ? 'success' : 'secondary' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>

                        </td>

                        <td class="text-center">

                            <div class="d-flex justify-content-center gap-1">

                                <form action="{{ route('admin.spareparts.up', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button class="btn btn-sm btn-light border"
                                            @if($loop->first) disabled @endif>
                                        ⬆
                                    </button>
                                </form>

                                <form action="{{ route('admin.spareparts.down', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button class="btn btn-sm btn-light border"
                                            @if($loop->last) disabled @endif>
                                        ⬇
                                    </button>
                                </form>

                            </div>

                        </td>

                        <td class="text-center">

                            <div class="d-flex justify-content-center gap-1">

                                <a href="{{ route('admin.spareparts.edit', $item->id) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.spareparts.destroy', $item->id) }}" method="POST" class="delete-form">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="8"
                            class="text-center py-5 text-muted">

                            <i class="bi bi-box-seam fs-1 d-block mb-2"></i>

                            Data sparepart belum tersedia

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