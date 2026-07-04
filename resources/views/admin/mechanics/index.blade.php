@extends('layouts.admin')

@section('content')

<style>
    .table th,
    .table td{
        vertical-align: middle;
        white-space: nowrap;
    }

    .object-fit-cover{
        object-fit: cover;
    }
</style>

<div class="container-fluid py-3">

    <div class="bg-primary text-white rounded-4 shadow-sm p-4 mb-4 d-flex justify-content-between align-items-center">

        <div>
            <h2 class="fw-bold mb-1">Manajemen Mekanik</h2>
            <p class="mb-0">
                Kelola data mekanik bengkel
            </p>
        </div>

        <a href="{{ route('admin.mechanics.create') }}" class="btn btn-light text-primary fw-semibold px-4"><i class="bi bi-plus-lg me-1"></i>
            Tambah Mekanik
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

                        <input type="text" name="search" class="form-control rounded-3" placeholder="Cari nama mekanik..." value="{{ request('search') }}">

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
                        <th class="py-3">Nama Mekanik</th>
                        <th class="py-3">No HP</th>
                        <th class="py-3">Keahlian</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($mechanics as $mechanic)

                    <tr class="border-top">

                        <td class="px-4 fw-semibold">
                            {{ $loop->iteration }}
                        </td>

                        <td>

                            <div class="fw-semibold text-dark">
                                {{ $mechanic->name }}
                            </div>

                        </td>

                        <td>
                            {{ $mechanic->phone ?? '-' }}
                        </td>

                        <td>

                            <span class="text-muted">
                                {{ $mechanic->skill ?? '-' }}
                            </span>

                        </td>

                        <td class="text-center">

                            <span class="badge rounded-pill px-3 py-2 bg-{{ ($mechanic->is_active ?? false) ? 'success' : 'secondary' }}">
                                {{ ($mechanic->is_active ?? false) ? 'Aktif' : 'Nonaktif' }}
                            </span>

                        </td>

                        <td class="text-center">

                            <div class="d-flex justify-content-center gap-1">

                                <a href="{{ route('admin.mechanics.edit', $mechanic->id) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.mechanics.destroy', $mechanic->id) }}" method="POST" class="delete-form">

                                    @csrf
                                    @method('DELETE')

                                    <button type="button" class="btn btn-sm btn-danger btn-delete">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6"
                            class="text-center py-5 text-muted">

                            <i class="bi bi-person-workspace fs-1 d-block mb-2"></i>

                            Data mekanik belum tersedia

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
    document.querySelectorAll('.btn-delete').forEach(button => {

        button.addEventListener('click', function () {

            if (confirm('Yakin ingin menghapus mekanik ini?')) {
                this.closest('form').submit();
            }

        });

    });
</script>

@endsection