@extends('layouts.app')

@section('title', 'Laporan Stok')
@section('page-title', 'Laporan Stok Barang Gudang')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok Tersedia</th>
                        <th>Stok Minimum</th>
                        <th>Status Stok</th>
                        <th>Status Barang</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $barang)
                        <tr class="{{ ! $barang->aktif ? 'table-secondary text-muted' : '' }}">
                            <td><code>{{ $barang->kode_barang }}</code></td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->kategori->nama_kategori }}</td>
                            <td class="fw-semibold">{{ $barang->stok }} {{ $barang->satuan }}</td>
                            <td>{{ $barang->stok_minimum }} {{ $barang->satuan }}</td>
                            <td>
                                @if(! $barang->aktif)
                                    <span class="badge bg-secondary">-</span>
                                @elseif($barang->isStokMenipis())
                                    <span class="badge bg-danger">Stok Minimum</span>
                                @else
                                    <span class="badge bg-success">Aman</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $barang->aktif ? 'bg-primary' : 'bg-secondary' }}">
                                    {{ $barang->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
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
