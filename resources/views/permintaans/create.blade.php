@extends('layouts.app')

@section('title', 'Ajukan Permintaan Barang')
@section('page-title', 'Form Pengajuan Permintaan Barang')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('permintaans.store') }}" method="POST" id="permintaan-form">
            @csrf
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Unit Pemohon</label>
                    <input type="text" class="form-control" value="{{ auth()->user()->unit?->nama_unit ?? '-' }}" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Permintaan</label>
                    <input type="date" name="tanggal_permintaan" class="form-control" value="{{ old('tanggal_permintaan', now()->toDateString()) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Catatan (Opsional)</label>
                    <input type="text" name="catatan" class="form-control" value="{{ old('catatan') }}" placeholder="Keperluan operasional unit">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-semibold mb-0">Daftar Barang yang Diminta</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" id="add-item-btn">
                    <i class="bi bi-plus-lg"></i> Tambah Baris
                </button>
            </div>

            <div class="table-responsive mb-3">
                <table class="table table-bordered align-middle" id="items-table">
                    <thead class="table-light">
                        <tr>
                            <th>Barang (Hanya Barang Aktif)</th>
                            <th style="width: 180px;">Jumlah</th>
                            <th style="width: 90px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="items-tbody">
                        @php
                            $oldItems = old('items', [['barang_id' => '', 'jumlah' => 1]]);
                        @endphp
                        @foreach($oldItems as $idx => $oldItem)
                            <tr class="item-row">
                                <td>
                                    <select name="items[{{ $idx }}][barang_id]" class="form-select" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($barangs as $barang)
                                            <option value="{{ $barang->id }}" @selected(($oldItem['barang_id'] ?? '') == $barang->id)>
                                                {{ $barang->kode_barang }} - {{ $barang->nama_barang }} (Stok: {{ $barang->stok }} {{ $barang->satuan }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $idx }}][jumlah]" class="form-control" value="{{ $oldItem['jumlah'] ?? 1 }}" min="1" required>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-row-btn">Hapus</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send me-1"></i> Kirim Permintaan
                </button>
                <a href="{{ route('permintaans.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<template id="item-row-template">
    <tr class="item-row">
        <td>
            <select name="items[__INDEX__][barang_id]" class="form-select" required>
                <option value="">-- Pilih Barang --</option>
                @foreach($barangs as $barang)
                    <option value="{{ $barang->id }}">
                        {{ $barang->kode_barang }} - {{ $barang->nama_barang }} (Stok: {{ $barang->stok }} {{ $barang->satuan }})
                    </option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="number" name="items[__INDEX__][jumlah]" class="form-control" value="1" min="1" required>
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-danger remove-row-btn">Hapus</button>
        </td>
    </tr>
</template>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.getElementById('items-tbody');
    const template = document.getElementById('item-row-template').innerHTML;
    let nextIndex = tbody.querySelectorAll('.item-row').length;

    document.getElementById('add-item-btn').addEventListener('click', function () {
        const html = template.replace(/__INDEX__/g, nextIndex++);
        tbody.insertAdjacentHTML('beforeend', html);
    });

    tbody.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row-btn')) {
            if (tbody.querySelectorAll('.item-row').length > 1) {
                e.target.closest('.item-row').remove();
            } else {
                alert('Minimal harus ada 1 baris barang.');
            }
        }
    });
});
</script>
@endpush
