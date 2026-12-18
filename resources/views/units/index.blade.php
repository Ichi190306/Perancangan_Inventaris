@extends('layouts.app')

@section('title', 'Data Unit')
@section('page-title', 'Kelola Data Unit')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Tambah Unit</div>
            <div class="card-body">
                <form action="{{ route('units.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Kode Unit</label>
                        <input type="text" name="kode_unit" class="form-control" value="{{ old('kode_unit') }}" placeholder="Contoh: UNIT-IT" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Unit</label>
                        <input type="text" name="nama_unit" class="form-control" value="{{ old('nama_unit') }}" placeholder="Contoh: Unit Teknologi Informasi" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Unit</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar Unit Kerja</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Unit</th>
                                <th>Pengguna</th>
                                <th>Permintaan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($units as $unit)
                                <tr>
                                    <td><code>{{ $unit->kode_unit }}</code></td>
                                    <td>{{ $unit->nama_unit }}</td>
                                    <td>{{ $unit->users_count }}</td>
                                    <td>{{ $unit->permintaans_count }}</td>
                                    <td>
                                        <a href="{{ route('units.edit', $unit) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form action="{{ route('units.destroy', $unit) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus unit ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data unit.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
