@extends('layouts.app')

@section('title', 'Laporan Mutasi Stok')
@section('page-title', 'Laporan Mutasi Stok')

@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('laporan.mutasi') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Barang</label>
                <select name="barang_id" class="form-select form-select-sm">
                    <option value="">Semua Barang</option>
                    @foreach($barangs as $barang)
                        <option value="{{ $barang->id }}" @selected(request('barang_id') == $barang->id)>
                            {{ $barang->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Jenis Mutasi</label>
                <select name="jenis_mutasi" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="masuk" @selected(request('jenis_mutasi') === 'masuk')>Masuk</option>
                    <option value="keluar" @selected(request('jenis_mutasi') === 'keluar')>Keluar</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="{{ request('dari') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="{{ request('sampai') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                <a href="{{ route('laporan.mutasi') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Stok Sebelum &rarr; Sesudah</th>
                        <th>Dasar Permintaan</th>
                        <th>Petugas</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mutasis as $mutasi)
                        <tr>
                            <td>{{ $mutasi->tanggal_mutasi->format('d/m/Y') }}</td>
                            <td>
                                <div>{{ $mutasi->barang->nama_barang }}</div>
                                <small class="text-muted">{{ $mutasi->barang->kode_barang }}</small>
                            </td>
                            <td>
                                @if($mutasi->jenis_mutasi === 'masuk')
                                    <span class="badge bg-success">Masuk</span>
                                @else
                                    <span class="badge bg-danger">Keluar</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $mutasi->jumlah }} {{ $mutasi->barang->satuan }}</td>
                            <td>{{ $mutasi->stok_sebelum }} &rarr; {{ $mutasi->stok_sesudah }}</td>
                            <td>
                                @if($mutasi->permintaan)
                                    <a href="{{ route('permintaans.show', $mutasi->permintaan) }}">
                                        <code>{{ $mutasi->permintaan->kode_permintaan }}</code>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $mutasi->user->name }}</td>
                            <td>{{ $mutasi->keterangan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-3">Belum ada data mutasi stok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($mutasis->hasPages())
        <div class="card-footer bg-white">
            {{ $mutasis->links() }}
        </div>
    @endif
</div>
@endsection
