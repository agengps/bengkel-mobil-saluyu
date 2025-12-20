@extends('layouts.admin')

@section('content')
<div class="container">
    <h4>Tambah Mekanik</h4>

    <form action="{{ route('admin.mechanics.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Mekanik</label>
            <input type="text" name="name" class="form-control" required>
            <input type="text" name="name" value="{{ $mechanic->name }}">

        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="phone" class="form-control">
            <input type="text" name="phone" value="{{ $mechanic->phone }}">

        </div>

        <div class="mb-3">
            <label>Keahlian</label>
            <select name="skill" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option>Servis Mesin</option>
                <option>Servis AC</option>
                <option>Kaki-kaki</option>
                <option>Kelistrikan</option>
            </select>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.mechanics.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
