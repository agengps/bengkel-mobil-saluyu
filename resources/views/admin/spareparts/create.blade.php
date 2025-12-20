@extends('layouts.admin')

@section('title', 'Tambah Sparepart')

@section('content')
<div class="container-fluid">

    <div class="row mb-3">
        <div class="col">
            <h4 class="fw-bold">Tambah Sparepart</h4>
        </div>
        <div class="col text-end">
            <a href="{{ route('admin.spareparts.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    {{-- Alert Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.spareparts.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                @include('admin.spareparts._form')

            </form>

        </div>
    </div>

</div>
@endsection
