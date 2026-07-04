@extends('layouts.admin')

@section('title', 'Tambah Penjualan Sparepart')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h4 class="fw-bold mb-1">

                        Tambah Penjualan Sparepart

                    </h4>

                    <small class="text-muted">

                        Input penjualan sparepart langsung

                    </small>

                </div>

                <a href="{{ route('admin.sparepart_sales.index') }}"
                   class="btn btn-secondary btn-sm">

                    <i class="bi bi-arrow-left"></i>
                    Kembali

                </a>

            </div>

            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('admin.sparepart_sales.store') }}" method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">

                            Nama Customer

                        </label>

                        <input type="text" name="customer_name" class="form-control" placeholder="Masukkan nama customer" required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">

                            Sparepart

                        </label>

                        <select name="sparepart_id" class="form-select" required>

                            <option value="">

                                -- Pilih Sparepart --

                            </option>

                            @foreach($spareparts as $sparepart)

                                <option value="{{ $sparepart->id }}">

                                    {{ $sparepart->name }}
                                    (Stok: {{ $sparepart->stock }})

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">

                            Jumlah

                        </label>

                        <input type="number" name="qty" class="form-control" min="1" required>

                    </div>

                </div>

                <hr>

                <button type="submit" class="btn btn-primary">

                    <i class="bi bi-save"></i>
                    Simpan Penjualan

                </button>

            </form>

        </div>

    </div>

</div>

@endsection