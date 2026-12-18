@extends('layouts.app')

@section('title', 'Edit Unit')
@section('page-title', 'Edit Data Unit')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 520px;">
    <div class="card-body">
        <form action="{{ route('units.update', $unit) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Kode Unit</label>
                <input type="text" name="kode_unit" class="form-control" value="{{ old('kode_unit', $unit->kode_unit) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Unit</label>
                <input type="text" name="nama_unit" class="form-control" value="{{ old('nama_unit', $unit->nama_unit) }}" required>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('units.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
