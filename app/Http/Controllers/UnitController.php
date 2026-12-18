<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UnitController extends Controller
{
    public function index(): View
    {
        $units = Unit::withCount(['users', 'permintaans'])->orderBy('nama_unit')->get();

        return view('units.index', compact('units'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_unit' => ['required', 'string', 'max:50', 'unique:units,kode_unit'],
            'nama_unit' => ['required', 'string', 'max:150'],
        ]);

        Unit::create($validated);

        return redirect()->route('units.index')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit(Unit $unit): View
    {
        return view('units.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit): RedirectResponse
    {
        $validated = $request->validate([
            'kode_unit' => ['required', 'string', 'max:50', 'unique:units,kode_unit,' . $unit->id],
            'nama_unit' => ['required', 'string', 'max:150'],
        ]);

        $unit->update($validated);

        return redirect()->route('units.index')->with('success', 'Unit berhasil diperbarui.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        if ($unit->users()->exists() || $unit->permintaans()->exists()) {
            return back()->with('error', 'Unit tidak dapat dihapus karena masih digunakan oleh pengguna atau permintaan.');
        }

        $unit->delete();

        return redirect()->route('units.index')->with('success', 'Unit berhasil dihapus.');
    }
}
