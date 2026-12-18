<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\MutasiStok;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function mutasi(Request $request): View
    {
        $query = MutasiStok::with(['barang.kategori', 'user', 'permintaan'])
            ->latest('tanggal_mutasi')
            ->latest('id');

        if ($request->filled('jenis_mutasi')) {
            $query->where('jenis_mutasi', $request->input('jenis_mutasi'));
        }

        if ($request->filled('barang_id')) {
            $query->where('barang_id', $request->integer('barang_id'));
        }

        if ($request->filled('dari')) {
            $query->whereDate('tanggal_mutasi', '>=', $request->input('dari'));
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_mutasi', '<=', $request->input('sampai'));
        }

        $mutasis = $query->paginate(25)->withQueryString();
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('laporan.mutasi', compact('mutasis', 'barangs'));
    }

    public function stok(): View
    {
        $barangs = Barang::with('kategori')->orderBy('nama_barang')->get();

        return view('laporan.stok', compact('barangs'));
    }
}
