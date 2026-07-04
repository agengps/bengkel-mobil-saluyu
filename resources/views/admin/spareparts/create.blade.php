@extends('layouts.admin')

@section('title', 'Tambah Sparepart')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Tambah Sparepart</h4>
            <p class="text-muted mb-0">
                Tambahkan data sparepart baru ke sistem bengkel
            </p>
        </div>

        <a href="{{ route('admin.spareparts.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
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

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-0">
            <h6 class="mb-0 fw-semibold">
                Form Input Sparepart
            </h6>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.spareparts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('admin.spareparts._form')

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('admin.spareparts.index') }}" class="btn btn-outline-secondary px-4">
                         <i class="bi bi-x-circle me-1"></i>
                         Batal
                    </a>

                <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-1"></i>
                         Simpan
                     </button>

                </div>

            </form>

        </div>
    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const priceInput = document.getElementById('price');

    if(priceInput){

        priceInput.addEventListener('input', function(e){

            let value = e.target.value;

            value = value.replace(/[^0-9]/g,'');

            e.target.value =
                new Intl.NumberFormat('id-ID')
                .format(value);

        });

    }

});

</script>
@endsection