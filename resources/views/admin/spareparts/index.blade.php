@extends('layouts.admin')

@section('title', 'Data Sparepart')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="row mb-3">
        <div class="col">
            <h4 class="fw-bold">Data Sparepart</h4>
        </div>
        <div class="col text-end">
            <a href="{{ route('admin.spareparts.create') }}" class="btn btn-success">
                + Tambah Sparepart
            </a>
        </div>
    </div>

    {{-- Alert Success --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th width="5%">No</th>
                            <th width="10%">Gambar</th>
                            <th>Nama</th>
                            <th width="15%">Harga</th>
                            <th width="10%">Stok</th>
                            <th width="10%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($spareparts as $index => $item)
                            <tr>
                                <td class="text-center">
                                    {{ $index + 1 }}
                                </td>

                                {{-- Gambar --}}
                                <td class="text-center">
                                    @if ($item->image)
                                        <img src="{{ asset('storage/'.$item->image) }}"
                                             class="img-thumbnail"
                                             style="max-height: 60px;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Nama --}}
                                <td>
                                    <strong>{{ $item->name }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ Str::limit($item->description, 50) }}
                                    </small>
                                </td>

                                {{-- Harga --}}
                                <td class="text-end">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </td>

                                {{-- Stok --}}
                                <td class="text-center">
                                    <span class="badge bg-info">
                                        {{ $item->stock }}
                                    </span>
                                </td>

                                {{-- Status --}}
                                <td class="text-center">
                                    @if ($item->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="text-center">
                                    <a href="{{ route('admin.spareparts.edit', $item->id) }}"
                                       class="btn btn-sm btn-primary mb-1">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.spareparts.destroy', $item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus sparepart ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger mb-1">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Data sparepart belum tersedia
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
