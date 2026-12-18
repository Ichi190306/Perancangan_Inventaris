<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(Request $request): View
    {
        $query = Barang::with('kategori')->orderBy('nama_barang');

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->integer('kategori_id'));
        }

        if ($request->filled('status')) {
            $query->where('aktif', $request->input('status') === 'aktif');
        }

        $barangs = $query->get();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barangs.index', compact('barangs', 'kategoris'));
    }

    public function create(): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barangs.create', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:50', 'unique:barangs,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'satuan' => ['required', 'string', 'max:50'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
        ]);

        Barang::create([
            ...$validated,
            'stok' => 0,
            'aktif' => true,
        ]);

        return redirect()->route('barangs.index')->with('success', 'Barang berhasil ditambahkan. Gunakan menu Barang Masuk untuk menambah stok.');
    }

    public function edit(Barang $barang): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barangs.edit', compact('barang', 'kategoris'));
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:50', 'unique:barangs,kode_barang,' . $barang->id],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'satuan' => ['required', 'string', 'max:50'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $barang->update([
            'kode_barang' => $validated['kode_barang'],
            'nama_barang' => $validated['nama_barang'],
            'kategori_id' => $validated['kategori_id'],
            'satuan' => $validated['satuan'],
            'stok_minimum' => $validated['stok_minimum'],
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('barangs.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        if ($barang->hasMutasi()) {
            $barang->update(['aktif' => false]);

            return redirect()->route('barangs.index')
                ->with('success', 'Barang memiliki riwayat mutasi/permintaan sehingga tidak dihapus permanen, melainkan dinonaktifkan.');
        }

        $barang->delete();

        return redirect()->route('barangs.index')->with('success', 'Barang berhasil dihapus.');
    }

    public function toggleAktif(Barang $barang): RedirectResponse
    {
        $barang->update(['aktif' => ! $barang->aktif]);
        $statusText = $barang->aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('barangs.index')->with('success', "Barang berhasil {$statusText}.");
    }
}
