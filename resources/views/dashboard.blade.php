@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard ' . $user->roleLabel())

@push('styles')
<style>
    .hero-banner {
        position: relative;
        overflow: hidden;
        border-radius: 1rem;
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 45%, #4338ca 100%);
        color: #ffffff;
        box-shadow: 0 12px 28px rgba(30, 27, 75, 0.18);
    }
    .hero-banner::before {
        content: "";
        position: absolute;
        top: -60px;
        right: -40px;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(129, 140, 248, 0.35) 0%, transparent 70%);
        pointer-events: none;
    }
    .hero-banner::after {
        content: "";
        position: absolute;
        bottom: -80px;
        left: 35%;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.22) 0%, transparent 70%);
        pointer-events: none;
    }
    .stat-card {
        position: relative;
        overflow: hidden;
        border-radius: 0.95rem !important;
    }
    .stat-card::after {
        content: "";
        position: absolute;
        inset: 0 0 auto 0;
        height: 3px;
        background: var(--stat-accent, #4f46e5);
    }
    .empty-state {
        padding: 2.75rem 1.5rem;
        text-align: center;
    }
    .empty-state-icon {
        width: 58px;
        height: 58px;
        border-radius: 1rem;
        background: #f1f5f9;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 0.85rem;
    }
</style>
@endpush

@section('content')
    {{-- Hero Welcome Banner --}}
    <div class="hero-banner p-4 mb-4">
        <div class="row align-items-center g-3 position-relative" style="z-index: 1;">
            <div class="col-lg-8">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2"
                     style="background: rgba(255,255,255,0.12); font-size: 0.78rem;">
                    <i class="bi bi-stars text-warning"></i>
                    <span>{{ $user->roleLabel() }} @if($user->unit) &bull; {{ $user->unit->nama_unit }} @endif</span>
                </div>
                <h3 class="fw-bold mb-1">Halo, {{ $user->name }}!</h3>
                <p class="text-white-50 small mb-0">
                    @if($user->isAdminGudang())
                        Pantau ketersediaan stok gudang, catat barang masuk, dan selesaikan penyerahan barang unit.
                    @elseif($user->isKepalaBagian())
                        Tinjau permintaan barang dari setiap unit kerja dan pastikan persetujuan sesuai ketersediaan stok.
                    @else
                        Ajukan permintaan barang untuk unit Anda dan pantau status persetujuannya secara real-time.
                    @endif
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                @if($user->isAdminGudang())
                    <a href="{{ route('stok-masuk.index') }}" class="btn btn-light fw-semibold shadow-sm me-1">
                        <i class="bi bi-box-arrow-in-down me-1 text-primary"></i> Barang Masuk
                    </a>
                    <a href="{{ route('permintaans.index') }}" class="btn btn-outline-light fw-semibold">
                        <i class="bi bi-truck me-1"></i> Penyerahan
                    </a>
                @elseif($user->isKepalaBagian())
                    <a href="{{ route('permintaans.index') }}" class="btn btn-light fw-semibold shadow-sm me-1">
                        <i class="bi bi-check2-square me-1 text-primary"></i> Tinjau Permintaan
                    </a>
                    <a href="{{ route('laporan.stok') }}" class="btn btn-outline-light fw-semibold">
                        <i class="bi bi-clipboard-data me-1"></i> Laporan Stok
                    </a>
                @else
                    <a href="{{ route('permintaans.create') }}" class="btn btn-light fw-semibold shadow-sm me-1">
                        <i class="bi bi-plus-circle me-1 text-primary"></i> Ajukan Permintaan
                    </a>
                    <a href="{{ route('permintaans.index') }}" class="btn btn-outline-light fw-semibold">
                        <i class="bi bi-clock-history me-1"></i> Riwayat
                    </a>
                @endif
            </div>
        </div>
    </div>

    @if($user->isAdminGudang())
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100" style="--stat-accent: #4f46e5;">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Barang Aktif</div>
                            <div class="fs-2 fw-bold mb-0">{{ $totalBarangAktif }}</div>
                            <div class="small text-muted mt-1">Total stok: {{ number_format($totalStokUnit) }}</div>
                        </div>
                        <div class="stat-icon bg-primary-subtle text-primary">
                            <i class="bi bi-boxes"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100" style="--stat-accent: #ef4444;">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Stok Minimum</div>
                            <div class="fs-2 fw-bold text-danger mb-0">{{ $barangStokMenipis->count() }}</div>
                            <div class="small text-muted mt-1">Perlu restock segera</div>
                        </div>
                        <div class="stat-icon bg-danger-subtle text-danger">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100" style="--stat-accent: #06b6d4;">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Siap Diserahkan</div>
                            <div class="fs-2 fw-bold text-info mb-0">{{ $siapDiserahkan->count() }}</div>
                            <div class="small text-muted mt-1">Menunggu serah terima</div>
                        </div>
                        <div class="stat-icon bg-info-subtle text-info">
                            <i class="bi bi-truck"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100" style="--stat-accent: #10b981;">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Mutasi Bulan Ini</div>
                            <div class="fs-2 fw-bold text-success mb-0">{{ $totalMutasiBulanIni }}</div>
                            <div class="small text-muted mt-1">Masuk &amp; keluar gudang</div>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Section --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-bar-chart-line me-2 text-primary"></i>Aktivitas Mutasi Stok (7 Hari Terakhir)</span>
                        <a href="{{ route('laporan.mutasi') }}" class="btn btn-sm btn-outline-secondary">Detail Mutasi</a>
                    </div>
                    <div class="card-body">
                        <canvas id="adminMutasiChart" height="110"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header bg-white fw-semibold">
                        <i class="bi bi-pie-chart me-2 text-primary"></i>Stok per Kategori
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <canvas id="adminKategoriChart" height="210"></canvas>
                    </div>
                </div>
            </div>
        </div>

        @if($barangStokMenipis->isNotEmpty())
            <div class="card border-warning-subtle mb-4 overflow-hidden">
                <div class="card-header bg-warning-subtle text-warning-emphasis fw-semibold d-flex justify-content-between align-items-center">
                    <span>
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Peringatan Stok Minimum — Perlu Segera Diisi Ulang
                    </span>
                    <a href="{{ route('stok-masuk.index') }}" class="btn btn-sm btn-warning fw-semibold">
                        <i class="bi bi-plus-circle me-1"></i> Catat Barang Masuk
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Stok Saat Ini</th>
                                    <th>Stok Minimum</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barangStokMenipis as $barang)
                                    <tr>
                                        <td><code class="text-primary">{{ $barang->kode_barang }}</code></td>
                                        <td class="fw-medium">{{ $barang->nama_barang }}</td>
                                        <td>{{ $barang->kategori->nama_kategori }}</td>
                                        <td class="text-danger fw-bold">{{ $barang->stok }} {{ $barang->satuan }}</td>
                                        <td>{{ $barang->stok_minimum }} {{ $barang->satuan }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-truck me-2 text-primary"></i>Permintaan Disetujui (Menunggu Penyerahan)</span>
                <a href="{{ route('permintaans.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if($siapDiserahkan->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Unit</th>
                                    <th>Pemohon</th>
                                    <th>Jumlah Item</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($siapDiserahkan as $permintaan)
                                    <tr>
                                        <td><code class="text-primary">{{ $permintaan->kode_permintaan }}</code></td>
                                        <td>{{ $permintaan->tanggal_permintaan->format('d/m/Y') }}</td>
                                        <td class="fw-medium">{{ $permintaan->unit->nama_unit }}</td>
                                        <td>{{ $permintaan->user->name }}</td>
                                        <td>{{ $permintaan->details->count() }} barang</td>
                                        <td>
                                            <a href="{{ route('permintaans.show', $permintaan) }}" class="btn btn-sm btn-success">
                                                Detail &amp; Serahkan
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                        <div class="fw-semibold text-dark">Belum ada permintaan siap diserahkan</div>
                        <div class="small text-muted">Permintaan yang sudah disetujui Kepala Bagian akan muncul di sini.</div>
                    </div>
                @endif
            </div>
        </div>
    @elseif($user->isKepalaBagian())
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100" style="--stat-accent: #f59e0b;">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Menunggu Persetujuan</div>
                            <div class="fs-2 fw-bold text-warning mb-0">{{ $permintaanPending->count() }}</div>
                            <div class="small text-muted mt-1">Perlu ditinjau</div>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning-emphasis">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100" style="--stat-accent: #06b6d4;">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Disetujui</div>
                            <div class="fs-2 fw-bold text-info mb-0">{{ $totalDisetujui }}</div>
                            <div class="small text-muted mt-1">Menunggu penyerahan</div>
                        </div>
                        <div class="stat-icon bg-info-subtle text-info-emphasis">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100" style="--stat-accent: #10b981;">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Diserahkan</div>
                            <div class="fs-2 fw-bold text-success mb-0">{{ $totalDiserahkan }}</div>
                            <div class="small text-muted mt-1">Selesai diproses</div>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100" style="--stat-accent: #ef4444;">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Ditolak</div>
                            <div class="fs-2 fw-bold text-danger mb-0">{{ $totalDitolak }}</div>
                            <div class="small text-muted mt-1">Dengan alasan jelas</div>
                        </div>
                        <div class="stat-icon bg-danger-subtle text-danger">
                            <i class="bi bi-x-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header bg-white fw-semibold">
                        <i class="bi bi-graph-up me-2 text-primary"></i>Tren Permintaan Masuk (7 Hari Terakhir)
                    </div>
                    <div class="card-body">
                        <canvas id="kabagTrendChart" height="110"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header bg-white fw-semibold">
                        <i class="bi bi-pie-chart me-2 text-primary"></i>Distribusi Status
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <canvas id="statusDoughnutChart" height="210"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-check2-square me-2 text-primary"></i>Permintaan Pending (Perlu Keputusan)</span>
                <a href="{{ route('permintaans.index') }}" class="btn btn-sm btn-outline-primary">Semua Permintaan</a>
            </div>
            <div class="card-body p-0">
                @if($permintaanPending->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Unit</th>
                                    <th>Pemohon</th>
                                    <th>Item</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($permintaanPending as $permintaan)
                                    <tr>
                                        <td><code class="text-primary">{{ $permintaan->kode_permintaan }}</code></td>
                                        <td>{{ $permintaan->tanggal_permintaan->format('d/m/Y') }}</td>
                                        <td class="fw-medium">{{ $permintaan->unit->nama_unit }}</td>
                                        <td>{{ $permintaan->user->name }}</td>
                                        <td>{{ $permintaan->details->count() }} barang</td>
                                        <td>
                                            <a href="{{ route('permintaans.show', $permintaan) }}" class="btn btn-sm btn-primary">
                                                Tinjau
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="bi bi-check2-all"></i></div>
                        <div class="fw-semibold text-dark">Semua permintaan sudah ditinjau</div>
                        <div class="small text-muted">Tidak ada permintaan berstatus Pending saat ini.</div>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100" style="--stat-accent: #f59e0b;">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Pending</div>
                            <div class="fs-2 fw-bold text-warning mb-0">{{ $totalPending }}</div>
                            <div class="small text-muted mt-1">Menunggu persetujuan</div>
                        </div>
                        <div class="stat-icon bg-warning-subtle text-warning-emphasis">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100" style="--stat-accent: #06b6d4;">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Disetujui</div>
                            <div class="fs-2 fw-bold text-info mb-0">{{ $totalDisetujui }}</div>
                            <div class="small text-muted mt-1">Siap diambil di gudang</div>
                        </div>
                        <div class="stat-icon bg-info-subtle text-info-emphasis">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100" style="--stat-accent: #10b981;">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Diserahkan</div>
                            <div class="fs-2 fw-bold text-success mb-0">{{ $totalDiserahkan }}</div>
                            <div class="small text-muted mt-1">Sudah diterima unit</div>
                        </div>
                        <div class="stat-icon bg-success-subtle text-success">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card stat-card h-100" style="--stat-accent: #ef4444;">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small fw-medium mb-1">Ditolak</div>
                            <div class="fs-2 fw-bold text-danger mb-0">{{ $totalDitolak }}</div>
                            <div class="small text-muted mt-1">Lihat alasan penolakan</div>
                        </div>
                        <div class="stat-icon bg-danger-subtle text-danger">
                            <i class="bi bi-x-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header bg-white fw-semibold">
                        <i class="bi bi-bar-chart me-2 text-primary"></i>Pengajuan Unit (7 Hari Terakhir)
                    </div>
                    <div class="card-body">
                        <canvas id="stafTrendChart" height="110"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header bg-white fw-semibold">
                        <i class="bi bi-pie-chart me-2 text-primary"></i>Status Permintaan Unit
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <canvas id="statusDoughnutChart" height="210"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-list-check me-2 text-primary"></i>Riwayat Permintaan Unit ({{ $user->unit?->nama_unit ?? '-' }})</span>
                <a href="{{ route('permintaans.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Ajukan Permintaan
                </a>
            </div>
            <div class="card-body p-0">
                @if($riwayatTerbaru->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Pemohon</th>
                                    <th>Jumlah Item</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($riwayatTerbaru as $permintaan)
                                    <tr>
                                        <td><code class="text-primary">{{ $permintaan->kode_permintaan }}</code></td>
                                        <td>{{ $permintaan->tanggal_permintaan->format('d/m/Y') }}</td>
                                        <td class="fw-medium">{{ $permintaan->user->name }}</td>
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
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="bi bi-file-earmark-plus"></i></div>
                        <div class="fw-semibold text-dark">Belum ada pengajuan permintaan</div>
                        <div class="small text-muted mb-3">Mulai ajukan permintaan barang kebutuhan unit Anda sekarang.</div>
                        <a href="{{ route('permintaans.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Ajukan Permintaan Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const labels = @json($chartLabels);
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#64748b';

    @if($user->isAdminGudang())
        new Chart(document.getElementById('adminMutasiChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Barang Masuk',
                        data: @json($chartMasuk),
                        backgroundColor: 'rgba(16, 185, 129, 0.8)',
                        borderRadius: 6,
                    },
                    {
                        label: 'Barang Keluar',
                        data: @json($chartKeluar),
                        backgroundColor: 'rgba(79, 70, 229, 0.8)',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'top' } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });

        new Chart(document.getElementById('adminKategoriChart'), {
            type: 'doughnut',
            data: {
                labels: @json($kategoriLabels),
                datasets: [{
                    data: @json($kategoriStok),
                    backgroundColor: ['#4f46e5', '#06b6d4', '#10b981', '#f59e0b', '#ec4899'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '65%',
                plugins: { legend: { position: 'bottom' } }
            }
        });
    @else
        const trendEl = document.getElementById('{{ $user->isKepalaBagian() ? "kabagTrendChart" : "stafTrendChart" }}');
        new Chart(trendEl, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Permintaan',
                    data: @json($user->isKepalaBagian() ? $chartPermintaan : $chartPermintaanUnit),
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.12)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointBackgroundColor: '#4f46e5'
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });

        const statusData = @json($statusCounts);
        const hasStatusData = statusData.some(v => v > 0);
        new Chart(document.getElementById('statusDoughnutChart'), {
            type: 'doughnut',
            data: {
                labels: hasStatusData ? ['Pending', 'Disetujui', 'Diserahkan', 'Ditolak'] : ['Belum Ada Data'],
                datasets: [{
                    data: hasStatusData ? statusData : [1],
                    backgroundColor: hasStatusData
                        ? ['#f59e0b', '#06b6d4', '#10b981', '#ef4444']
                        : ['#e2e8f0'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '65%',
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: { enabled: hasStatusData }
                }
            }
        });
    @endif
});
</script>
@endpush
