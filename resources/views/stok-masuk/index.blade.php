@extends('layouts.app')

@section('title', 'Barang Masuk')
@section('page-title', 'Catat Barang Masuk (Stok Masuk)')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Form Barang Masuk</div>
            <div class="card-body">
                <form action="{{ route('stok-masuk.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Barang</label>
                        <select name="barang_id" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" @selected(old('barang_id') == $barang->id)>
                                    {{ $barang->kode_barang }} - {{ $barang->nama_barang }} (Stok: {{ $barang->stok }} {{ $barang->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Masuk</label>
                        <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', 1) }}" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Mutasi</label>
                        <input type="date" name="tanggal_mutasi" class="form-control" value="{{ old('tanggal_mutasi', now()->toDateString()) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}" placeholder="Contoh: Pembelian supplier / Restock">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Stok Masuk</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Riwayat Barang Masuk Terbaru</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Stok</th>
                                <th>Petugas</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatMasuk as $mutasi)
                                <tr>
                                    <td>{{ $mutasi->tanggal_mutasi->format('d/m/Y') }}</td>
                                    <td>{{ $mutasi->barang->nama_barang }}</td>
                                    <td class="text-success fw-semibold">+{{ $mutasi->jumlah }}</td>
                                    <td>{{ $mutasi->stok_sebelum }} &rarr; {{ $mutasi->stok_sesudah }}</td>
                                    <td>{{ $mutasi->user->name }}</td>
                                    <td>{{ $mutasi->keterangan }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada riwayat barang masuk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
