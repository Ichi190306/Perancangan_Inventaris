@extends('layouts.app')

@section('title', 'Daftar Permintaan')
@section('page-title', 'Daftar Permintaan Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" action="{{ route('permintaans.index') }}" class="d-flex gap-2">
        <select name="status" class="form-select form-select-sm" style="width: auto;">
            <option value="">{{ auth()->user()->isAdminGudang() ? 'Disetujui & Diserahkan' : 'Semua Status' }}</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
            <option value="diserahkan" @selected(request('status') === 'diserahkan')>Diserahkan</option>
            <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
            <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
    </form>

    @if(auth()->user()->isStafUnit())
        <a href="{{ route('permintaans.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Ajukan Permintaan
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Unit</th>
                        <th>Pemohon</th>
                        <th>Item</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permintaans as $permintaan)
                        <tr>
                            <td><code>{{ $permintaan->kode_permintaan }}</code></td>
                            <td>{{ $permintaan->tanggal_permintaan->format('d/m/Y') }}</td>
                            <td>{{ $permintaan->unit->nama_unit }}</td>
                            <td>{{ $permintaan->user->name }}</td>
                            <td>{{ $permintaan->details->count() }} barang</td>
                            <td>
                                <span class="badge {{ $permintaan->statusBadgeClass() }}">
                                    {{ $permintaan->statusLabel() }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('permintaans.show', $permintaan) }}" class="btn btn-sm btn-outline-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Belum ada data permintaan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($permintaans->hasPages())
        <div class="card-footer bg-white">
            {{ $permintaans->links() }}
        </div>
    @endif
</div>
@endsection
