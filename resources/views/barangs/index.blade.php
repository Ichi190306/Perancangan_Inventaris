@extends('layouts.app')

@section('title', 'Data Barang')
@section('page-title', 'Kelola Data Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="{{ route('barangs.index') }}" class="d-flex gap-2 flex-wrap">
        <select name="kategori_id" class="form-select form-select-sm" style="width: auto;">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>
                    {{ $kategori->nama_kategori }}
                </option>
            @endforeach
        </select>
        <select name="status" class="form-select form-select-sm" style="width: auto;">
            <option value="">Semua Status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
    </form>

    <a href="{{ route('barangs.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Barang
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Stok Min</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $barang)
                        <tr class="{{ ! $barang->aktif ? 'table-secondary text-muted' : '' }}">
                            <td><code>{{ $barang->kode_barang }}</code></td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->kategori->nama_kategori }}</td>
                            <td class="{{ $barang->aktif && $barang->isStokMenipis() ? 'text-danger fw-bold' : '' }}">
                                {{ $barang->stok }} {{ $barang->satuan }}
                                @if($barang->aktif && $barang->isStokMenipis())
                                    <span class="badge bg-danger ms-1">Min</span>
                                @endif
                            </td>
                            <td>{{ $barang->stok_minimum }} {{ $barang->satuan }}</td>
                            <td>
                                <span class="badge {{ $barang->aktif ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $barang->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('barangs.edit', $barang) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('barangs.toggle-aktif', $barang) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-warning">
                                        {{ $barang->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form action="{{ route('barangs.destroy', $barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus atau nonaktifkan barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Belum ada data barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
