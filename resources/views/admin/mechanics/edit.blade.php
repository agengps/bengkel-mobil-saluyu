@extends('layouts.admin')

@section('content')

<style>

    body{
        background:#f4f7fb;
    }

    .page-header{
        background:linear-gradient(135deg,#0d6efd,#0047b3);
        color:white;
        border-radius:20px;
        padding:25px 30px;
        margin-bottom:25px;
        box-shadow:0 8px 20px rgba(13,110,253,.15);
    }

    .page-header h2{
        margin:0;
        font-weight:700;
    }

    .page-header small{
        opacity:.9;
    }

    .modern-card{
        border:none;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 5px 20px rgba(0,0,0,.08);
    }

    .modern-card .card-body{
        padding:30px;
    }

    .mechanic-info{
        background:#eef6ff;
        border:1px solid #d8e9ff;
        border-radius:15px;
        padding:15px 20px;
        margin-bottom:25px;
    }

    .mechanic-name{
        color:#0d6efd;
        font-weight:700;
        font-size:18px;
    }

    .form-label{
        font-weight:600;
        color:#344054;
        margin-bottom:8px;
    }

    .form-control,
    .form-select{
        border-radius:12px;
        min-height:50px;
        border:1px solid #dbe5f1;
    }

    .form-control:focus,
    .form-select:focus{
        border-color:#0d6efd;
        box-shadow:0 0 0 .15rem rgba(13,110,253,.15);
    }

    .input-icon{
        position:relative;
    }

    .input-icon i{
        position:absolute;
        left:15px;
        top:50%;
        transform:translateY(-50%);
        color:#6c757d;
    }

    .input-icon input,
    .input-icon select{
        padding-left:45px;
    }

    .skill-box{
        background:#f8fbff;
        border:1px solid #dbeafe;
        border-radius:14px;
        padding:15px;
        margin-top:10px;
    }

    .btn-update{
        background:#0d6efd;
        border:none;
        border-radius:12px;
        padding:12px 24px;
        font-weight:600;
    }

    .btn-update:hover{
        background:#0b5ed7;
    }

    .btn-back{
        border-radius:12px;
        padding:12px 24px;
        font-weight:600;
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

            <h2>Edit Mekanik</h2>

            <small>
                Perbarui informasi mekanik bengkel
            </small>

        </div>

        <a href="{{ route('admin.mechanics.index') }}" class="btn btn-light">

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

        <div class="card-body">

            <div class="mechanic-info">

                <div class="mechanic-name">

                    <i class="bi bi-person-gear me-2"></i>

                    {{ $mechanic->name }}

                </div>

                <small class="text-muted">

                    Data mekanik yang sedang diedit

                </small>

            </div>

            <form action="{{ route('admin.mechanics.update', $mechanic->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-4">

                        <label class="form-label">

                            Nama Mekanik

                        </label>

                        <div class="input-icon">

                            <i class="bi bi-person-fill"></i>

                            <input type="text" name="name" class="form-control" value="{{ old('name', $mechanic->name) }}" placeholder="Masukkan nama mekanik" required>

                        </div>

                    </div>

                    <div class="col-md-6 mb-4">

                        <label class="form-label">

                            No HP

                        </label>

                        <div class="input-icon">

                            <i class="bi bi-telephone-fill"></i>

                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $mechanic->phone) }}" placeholder="08xxxxxxxxxx">

                        </div>

                    </div>

                    <div class="col-md-12">

                        <label class="form-label">

                            Keahlian

                        </label>

                        <div class="input-icon">

                            <i class="bi bi-tools"></i>

                            <select name="skill" class="form-select" required>

                                <option value="">
                                    Pilih Keahlian
                                </option>

                                <option value="Servis Mesin"
                                    {{ old('skill', $mechanic->skill) == 'Servis Mesin' ? 'selected' : '' }}>
                                    Servis Mesin
                                </option>

                                <option value="Servis AC"
                                    {{ old('skill', $mechanic->skill) == 'Servis AC' ? 'selected' : '' }}>
                                    Servis AC
                                </option>

                                <option value="Kaki-kaki"
                                    {{ old('skill', $mechanic->skill) == 'Kaki-kaki' ? 'selected' : '' }}>
                                    Kaki-kaki
                                </option>

                                <option value="Kelistrikan"
                                    {{ old('skill', $mechanic->skill) == 'Kelistrikan' ? 'selected' : '' }}>
                                    Kelistrikan
                                </option>

                            </select>

                        </div>

                        <div class="skill-box">

                            <small class="text-muted">

                                Pilih bidang utama yang dikuasai mekanik untuk mempermudah pembagian pekerjaan servis.

                            </small>

                        </div>

                    </div>

                </div>

                <div class="action-area text-end">

                    <a href="{{ route('admin.mechanics.index') }}" class="btn btn-outline-secondary btn-back">

                        Batal

                    </a>

                    <button type="submit" class="btn btn-update text-white ms-2">

                        <i class="bi bi-check-circle me-1"></i>
                        Update Mekanik

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection