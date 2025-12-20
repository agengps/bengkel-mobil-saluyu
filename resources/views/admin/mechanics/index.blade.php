@extends('layouts.admin')

@section('content')

<div class="container">
    <h4 class="mb-3">Manajemen Mekanik</h4>

    <a href="{{ route('admin.mechanics.create') }}" class="btn btn-primary mb-3">
        Tambah Mekanik
    </a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>No HP</th>
                <th>Keahlian</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mechanics as $mechanic)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $mechanic->name }}</td>
                <td>{{ $mechanic->phone ?? '-' }}</td>
                <td>{{ $mechanic->skill }}</td>
                <td>
                    @if($mechanic->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.mechanics.edit', $mechanic->id) }}"
                       class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('admin.mechanics.destroy', $mechanic->id) }}"
                          method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin hapus mekanik?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
