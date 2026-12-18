<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\MutasiStok;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StokMasukController extends Controller
{
    public function index(): View
    {
        $barangs = Barang::aktif()->with('kategori')->orderBy('nama_barang')->get();
        $riwayatMasuk = MutasiStok::with(['barang', 'user'])
            ->where('jenis_mutasi', MutasiStok::JENIS_MASUK)
            ->latest()
            ->limit(25)
            ->get();

        return view('stok-masuk.index', compact('barangs', 'riwayatMasuk'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'barang_id' => ['required', 'exists:barangs,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_mutasi' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $request): void {
            $barang = Barang::lockForUpdate()->findOrFail($validated['barang_id']);
            $stokSebelum = $barang->stok;
            $stokSesudah = $stokSebelum + $validated['jumlah'];

            $barang->update(['stok' => $stokSesudah]);

            MutasiStok::create([
                'barang_id' => $barang->id,
                'user_id' => $request->user()->id,
                'permintaan_id' => null,
                'jenis_mutasi' => MutasiStok::JENIS_MASUK,
                'jumlah' => $validated['jumlah'],
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'tanggal_mutasi' => $validated['tanggal_mutasi'],
                'keterangan' => ($validated['keterangan'] ?? null) ?: 'Barang masuk gudang',
            ]);
        });

        return redirect()->route('stok-masuk.index')->with('success', 'Stok barang masuk berhasil dicatat.');
    }
}
