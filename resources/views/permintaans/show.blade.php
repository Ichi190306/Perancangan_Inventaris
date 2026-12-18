@extends('layouts.app')

@section('title', 'Detail Permintaan ' . $permintaan->kode_permintaan)
@section('page-title', 'Detail Permintaan: ' . $permintaan->kode_permintaan)

@section('content')
<div class="card mb-4">
    <div class="card-body py-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            @php
                $isCancelledOrRejected = in_array($permintaan->status, ['ditolak', 'dibatalkan']);
                $step1Done = true;
                $step2Done = in_array($permintaan->status, ['disetujui', 'diserahkan']);
                $step3Done = $permintaan->status === 'diserahkan';
            @endphp
            <div class="d-flex align-items-center gap-2">
                <span class="badge {{ $step1Done ? 'bg-primary' : 'bg-secondary-subtle text-secondary' }}">1</span>
                <span class="small fw-semibold">Diajukan (Pending)</span>
            </div>
            <div class="flex-grow-1 border-top d-none d-md-block"></div>
            @if($isCancelledOrRejected)
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ $permintaan->status === 'ditolak' ? 'bg-danger' : 'bg-secondary' }}">!</span>
                    <span class="small fw-semibold {{ $permintaan->status === 'ditolak' ? 'text-danger' : 'text-secondary' }}">
                        {{ $permintaan->statusLabel() }}
                    </span>
                </div>
            @else
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ $step2Done ? 'bg-info text-dark' : 'bg-light text-muted border' }}">2</span>
                    <span class="small fw-semibold {{ $step2Done ? 'text-dark' : 'text-muted' }}">Disetujui Kepala Bagian</span>
                </div>
                <div class="flex-grow-1 border-top d-none d-md-block"></div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge {{ $step3Done ? 'bg-success' : 'bg-light text-muted border' }}">3</span>
                    <span class="small fw-semibold {{ $step3Done ? 'text-success' : 'text-muted' }}">Diserahkan Admin Gudang</span>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                <span>Informasi Permintaan</span>
                <span class="badge {{ $permintaan->statusBadgeClass() }}">
                    {{ $permintaan->statusLabel() }}
                </span>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th class="text-muted" style="width: 150px;">Kode</th>
                        <td><code>{{ $permintaan->kode_permintaan }}</code></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tanggal</th>
                        <td>{{ $permintaan->tanggal_permintaan->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Unit Pemohon</th>
                        <td>{{ $permintaan->unit->nama_unit }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Pemohon</th>
                        <td>{{ $permintaan->user->name }}</td>
                    </tr>
                    @if($permintaan->catatan)
                        <tr>
                            <th class="text-muted">Catatan</th>
                            <td>{{ $permintaan->catatan }}</td>
                        </tr>
                    @endif
                    @if($permintaan->approver)
                        <tr>
                            <th class="text-muted">Diputuskan Oleh</th>
                            <td>{{ $permintaan->approver->name }} ({{ $permintaan->approved_at?->format('d/m/Y H:i') }})</td>
                        </tr>
                    @endif
                    @if($permintaan->alasan_tolak)
                        <tr>
                            <th class="text-muted">Alasan Penolakan</th>
                            <td class="text-danger fw-semibold">{{ $permintaan->alasan_tolak }}</td>
                        </tr>
                    @endif
                    @if($permintaan->handoverUser)
                        <tr>
                            <th class="text-muted">Diserahkan Oleh</th>
                            <td>{{ $permintaan->handoverUser->name }} ({{ $permintaan->handed_over_at?->format('d/m/Y H:i') }})</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        {{-- Aksi sesuai peran & status --}}
        @if(auth()->user()->isStafUnit() && $permintaan->status === \App\Models\Permintaan::STATUS_PENDING)
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body">
                    <form action="{{ route('permintaans.cancel', $permintaan) }}" method="POST" onsubmit="return confirm('Batalkan permintaan ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-x-circle me-1"></i> Batalkan Permintaan
                        </button>
                    </form>
                </div>
            </div>
        @endif

        @if(auth()->user()->isKepalaBagian() && $permintaan->status === \App\Models\Permintaan::STATUS_PENDING)
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-white fw-semibold">Keputusan Kepala Bagian</div>
                <div class="card-body">
                    <form action="{{ route('permintaans.approve', $permintaan) }}" method="POST" class="mb-3" onsubmit="return confirm('Setujui permintaan ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-1"></i> Setujui Permintaan
                        </button>
                    </form>

                    <hr>

                    <form action="{{ route('permintaans.reject', $permintaan) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Alasan Penolakan (Wajib)</label>
                            <textarea name="alasan_tolak" class="form-control" rows="2" placeholder="Tuliskan alasan penolakan..." required>{{ old('alasan_tolak') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Tolak permintaan ini?')">
                            <i class="bi bi-x-octagon me-1"></i> Tolak Permintaan
                        </button>
                    </form>
                </div>
            </div>
        @endif

        @if(auth()->user()->isAdminGudang() && $permintaan->status === \App\Models\Permintaan::STATUS_DISETUJUI)
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-white fw-semibold">Penyerahan Barang</div>
                <div class="card-body">
                    <p class="small text-muted">Sistem akan memeriksa ulang ketersediaan stok sebelum menyerahkan barang dan mencatat mutasi keluar.</p>
                    <form action="{{ route('permintaans.handover', $permintaan) }}" method="POST" onsubmit="return confirm('Serahkan barang sekarang? Stok gudang akan berkurang.')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-box-arrow-up me-1"></i> Serahkan Barang
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar Barang Diminta</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Jumlah Diminta</th>
                                <th>Stok Gudang Saat Ini</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($permintaan->details as $detail)
                                @php
                                    $kurang = $detail->jumlah_permintaan > $detail->barang->stok;
                                @endphp
                                <tr>
                                    <td><code>{{ $detail->barang->kode_barang }}</code></td>
                                    <td>{{ $detail->barang->nama_barang }}</td>
                                    <td>{{ $detail->barang->kategori->nama_kategori }}</td>
                                    <td class="fw-semibold">{{ $detail->jumlah_permintaan }} {{ $detail->barang->satuan }}</td>
                                    <td class="{{ $kurang && in_array($permintaan->status, ['pending', 'disetujui']) ? 'text-danger fw-bold' : '' }}">
                                        {{ $detail->barang->stok }} {{ $detail->barang->satuan }}
                                        @if($kurang && in_array($permintaan->status, ['pending', 'disetujui']))
                                            <span class="badge bg-danger ms-1">Kurang</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if($permintaan->mutasiStoks->isNotEmpty())
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-white fw-semibold">Mutasi Stok Terkait</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Barang</th>
                                    <th>Jumlah Keluar</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($permintaan->mutasiStoks as $mutasi)
                                    <tr>
                                        <td>{{ $mutasi->tanggal_mutasi->format('d/m/Y') }}</td>
                                        <td>{{ $mutasi->barang->nama_barang }}</td>
                                        <td class="text-danger">-{{ $mutasi->jumlah }}</td>
                                        <td>{{ $mutasi->stok_sebelum }} &rarr; {{ $mutasi->stok_sesudah }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <div class="mt-3">
            <a href="{{ route('permintaans.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection
