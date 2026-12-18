<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\MutasiStok;
use App\Models\Permintaan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $data = [
            'user' => $user,
            'totalBarangAktif' => Barang::aktif()->count(),
            'totalStokUnit' => (int) Barang::aktif()->sum('stok'),
            'barangStokMenipis' => Barang::with('kategori')->stokMenipis()->orderBy('stok')->get(),
        ];

        // 7-day chart labels
        $days = collect(range(6, 0))->map(fn (int $offset) => Carbon::today()->subDays($offset));
        $data['chartLabels'] = $days->map(fn (Carbon $d) => $d->format('d M'))->values();

        if ($user->isAdminGudang()) {
            $data['siapDiserahkan'] = Permintaan::with(['unit', 'user', 'details.barang'])
                ->where('status', Permintaan::STATUS_DISETUJUI)
                ->latest()
                ->get();
            $data['totalMutasiBulanIni'] = MutasiStok::whereMonth('tanggal_mutasi', now()->month)
                ->whereYear('tanggal_mutasi', now()->year)
                ->count();
            $data['totalPending'] = Permintaan::where('status', Permintaan::STATUS_PENDING)->count();

            $data['chartMasuk'] = $days->map(fn (Carbon $d) => (int) MutasiStok::whereDate('tanggal_mutasi', $d)
                ->where('jenis_mutasi', MutasiStok::JENIS_MASUK)->sum('jumlah'))->values();
            $data['chartKeluar'] = $days->map(fn (Carbon $d) => (int) MutasiStok::whereDate('tanggal_mutasi', $d)
                ->where('jenis_mutasi', MutasiStok::JENIS_KELUAR)->sum('jumlah'))->values();

            $kategoris = Kategori::withSum(['barangs' => fn ($q) => $q->where('aktif', true)], 'stok')->get();
            $data['kategoriLabels'] = $kategoris->pluck('nama_kategori')->values();
            $data['kategoriStok'] = $kategoris->pluck('barangs_sum_stok')->map(fn ($v) => (int) ($v ?? 0))->values();
        } elseif ($user->isKepalaBagian()) {
            $data['permintaanPending'] = Permintaan::with(['unit', 'user', 'details.barang'])
                ->where('status', Permintaan::STATUS_PENDING)
                ->latest()
                ->get();
            $data['totalDisetujui'] = Permintaan::where('status', Permintaan::STATUS_DISETUJUI)->count();
            $data['totalDitolak'] = Permintaan::where('status', Permintaan::STATUS_DITOLAK)->count();
            $data['totalDiserahkan'] = Permintaan::where('status', Permintaan::STATUS_DISERAHKAN)->count();

            $data['chartPermintaan'] = $days->map(fn (Carbon $d) => Permintaan::whereDate('tanggal_permintaan', $d)->count())->values();
            $data['statusCounts'] = [
                $data['permintaanPending']->count(),
                $data['totalDisetujui'],
                $data['totalDiserahkan'],
                $data['totalDitolak'],
            ];
        } else {
            $unitQuery = Permintaan::where('unit_id', $user->unit_id);
            $data['totalPending'] = (clone $unitQuery)->where('status', Permintaan::STATUS_PENDING)->count();
            $data['totalDisetujui'] = (clone $unitQuery)->where('status', Permintaan::STATUS_DISETUJUI)->count();
            $data['totalDiserahkan'] = (clone $unitQuery)->where('status', Permintaan::STATUS_DISERAHKAN)->count();
            $data['totalDitolak'] = (clone $unitQuery)->where('status', Permintaan::STATUS_DITOLAK)->count();
            $data['riwayatTerbaru'] = Permintaan::with(['user', 'details.barang'])
                ->where('unit_id', $user->unit_id)
                ->latest()
                ->limit(8)
                ->get();

            $data['chartPermintaanUnit'] = $days->map(fn (Carbon $d) => Permintaan::where('unit_id', $user->unit_id)
                ->whereDate('tanggal_permintaan', $d)->count())->values();
            $data['statusCounts'] = [
                $data['totalPending'],
                $data['totalDisetujui'],
                $data['totalDiserahkan'],
                $data['totalDitolak'],
            ];
        }

        return view('dashboard', $data);
    }
}
