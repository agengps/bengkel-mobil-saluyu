@extends('layouts.admin')

@section('title', 'Edit Sparepart')

@section('content')

<style>
    body{
        background:#f4f7fb;
    }

    .page-header{
        background:linear-gradient(135deg,#0d6efd,#0047b3);
        color:white;
        padding:25px 30px;
        border-radius:20px;
        margin-bottom:25px;
        box-shadow:0 5px 20px rgba(13,110,253,.15);
    }

    .modern-card{
        border:none;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 4px 20px rgba(0,0,0,.08);
    }

    .modern-card .card-header{
        background:white;
        border-bottom:1px solid #edf2f7;
        padding:18px 25px;
    }

    .modern-card .card-body{
        padding:25px;
    }

    .form-label{
        font-weight:600;
        margin-bottom:8px;
    }

    .form-control,
    .form-select{
        border-radius:12px;
        min-height:48px;
        border:1px solid #dbe5f1;
    }

    textarea.form-control{
        min-height:120px;
    }

    .form-control:focus,
    .form-select:focus{
        border-color:#0d6efd;
        box-shadow:0 0 0 .15rem rgba(13,110,253,.15);
    }

    .preview-box{
        background:#f8fbff;
        border:1px solid #e5eef9;
        border-radius:15px;
        padding:15px;
    }

    .preview-image{
        width:220px;
        border-radius:15px;
        border:3px solid #eef2f7;
        object-fit:cover;
    }

    .action-area{
        border-top:1px solid #edf2f7;
        margin-top:25px;
        padding-top:20px;
    }
</style>

<div class="container-fluid py-3">

    <div class="page-header d-flex justify-content-between align-items-center">

        <div>
            <h3 class="fw-bold mb-1">
                Edit Sparepart
            </h3>

            <small>
                Perbarui informasi sparepart yang tersedia di bengkel
            </small>
        </div>

        <a href="{{ route('admin.spareparts.index') }}" class="btn btn-light">

            <i class="bi bi-arrow-left me-1"></i>
            Kembali

        </a>

    </div>

    @if ($errors->any())
        <div class="alert alert-danger shadow-sm border-0">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>
    @endif

    <div class="card modern-card">

        <div class="card-header">
            <h5 class="mb-0 fw-semibold">
                Form Edit Sparepart
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.spareparts.update', $sparepart->id) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')
                @include('admin.spareparts._form')

                <div class="preview-box mt-4">

                    <label class="form-label">
                        Gambar Saat Ini
                    </label>

                    <div>

                        @if($sparepart->image)

                            <img src="{{ asset('storage/'.$sparepart->image) }}"
                                 class="preview-image">

                        @else

                            <div class="text-muted">
                                Tidak ada gambar
                            </div>

                        @endif

                    </div>

                </div>

                <div class="mt-4">

                    <label class="form-label">
                        Ganti Gambar (Opsional)
                    </label>

                    <input type="file" name="image" class="form-control" accept="image/*">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar
                    </small>

                </div>

                <div class="action-area text-end">

                    <a href="{{ route('admin.spareparts.index') }}" class="btn btn-outline-secondary">
                        Batal

                    </a>

                    <button type="submit" class="btn btn-primary px-4 ms-2">

                        <i class="bi bi-check-circle me-1"></i>
                        Update Sparepart

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection