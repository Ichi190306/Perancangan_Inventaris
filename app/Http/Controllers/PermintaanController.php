<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\MutasiStok;
use App\Models\Permintaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PermintaanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Permintaan::with(['unit', 'user', 'details.barang'])
            ->latest('tanggal_permintaan')
            ->latest('id');

        if ($user->isStafUnit()) {
            $query->where('unit_id', $user->unit_id);
        } elseif ($user->isAdminGudang() && ! $request->filled('status')) {
            // Admin gudang fokus melihat permintaan yang disetujui & diserahkan, namun tetap bisa filter semua status
            $query->whereIn('status', [Permintaan::STATUS_DISETUJUI, Permintaan::STATUS_DISERAHKAN]);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $permintaans = $query->paginate(20)->withQueryString();

        return view('permintaans.index', compact('permintaans'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->user()->unit_id) {
            return redirect()->route('dashboard')
                ->with('error', 'Akun Anda belum terhubung ke unit kerja. Hubungi Admin Gudang.');
        }

        $barangs = Barang::aktif()->with('kategori')->orderBy('nama_barang')->get();

        return view('permintaans.create', compact('barangs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->unit_id) {
            return back()->with('error', 'Akun Anda belum terhubung ke unit kerja.');
        }

        $validated = $request->validate([
            'tanggal_permintaan' => ['required', 'date'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.barang_id' => [
                'required',
                'distinct',
                Rule::exists('barangs', 'id')->where('aktif', true),
            ],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Minimal harus ada 1 barang yang diminta.',
            'items.*.barang_id.distinct' => 'Satu barang tidak boleh muncul dua kali dalam satu permintaan.',
            'items.*.barang_id.exists' => 'Barang yang dipilih tidak valid atau sudah dinonaktifkan.',
            'items.*.jumlah.min' => 'Jumlah barang yang diminta harus lebih dari 0.',
        ]);

        $permintaan = DB::transaction(function () use ($validated, $user): Permintaan {
            $kode = 'REQ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            $permintaan = Permintaan::create([
                'kode_permintaan' => $kode,
                'unit_id' => $user->unit_id,
                'user_id' => $user->id,
                'tanggal_permintaan' => $validated['tanggal_permintaan'],
                'status' => Permintaan::STATUS_PENDING,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $permintaan->details()->create([
                    'barang_id' => $item['barang_id'],
                    'jumlah_permintaan' => $item['jumlah'],
                ]);
            }

            return $permintaan;
        });

        return redirect()->route('permintaans.show', $permintaan)
            ->with('success', 'Permintaan barang berhasil diajukan dengan status Pending.');
    }

    public function show(Request $request, Permintaan $permintaan): View
    {
        $user = $request->user();

        if ($user->isStafUnit() && $permintaan->unit_id !== $user->unit_id) {
            abort(403, 'Anda tidak memiliki akses ke permintaan milik unit lain.');
        }

        $permintaan->load(['unit', 'user', 'approver', 'handoverUser', 'details.barang.kategori', 'mutasiStoks']);

        return view('permintaans.show', compact('permintaan'));
    }

    public function cancel(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $user = $request->user();

        if ($permintaan->unit_id !== $user->unit_id) {
            abort(403, 'Anda tidak dapat membatalkan permintaan milik unit lain.');
        }

        if ($permintaan->status !== Permintaan::STATUS_PENDING) {
            return back()->with('error', 'Permintaan yang sudah diproses tidak dapat dibatalkan.');
        }

        $permintaan->update([
            'status' => Permintaan::STATUS_DIBATALKAN,
        ]);

        return redirect()->route('permintaans.show', $permintaan)
            ->with('success', 'Permintaan berhasil dibatalkan.');
    }

    public function approve(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $error = DB::transaction(function () use ($request, $permintaan): ?string {
            $locked = Permintaan::with('details.barang')->lockForUpdate()->findOrFail($permintaan->id);

            if ($locked->status !== Permintaan::STATUS_PENDING) {
                return 'Hanya permintaan berstatus Pending yang dapat disetujui.';
            }

            foreach ($locked->details as $detail) {
                $barang = Barang::lockForUpdate()->findOrFail($detail->barang_id);

                if (! $barang->aktif) {
                    return "Barang {$barang->nama_barang} sudah nonaktif.";
                }

                if ($detail->jumlah_permintaan > $barang->stok) {
                    return "Stok {$barang->nama_barang} tidak mencukupi (tersedia: {$barang->stok} {$barang->satuan}, diminta: {$detail->jumlah_permintaan} {$barang->satuan}).";
                }
            }

            $locked->update([
                'status' => Permintaan::STATUS_DISETUJUI,
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
                'alasan_tolak' => null,
            ]);

            return null;
        });

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return redirect()->route('permintaans.show', $permintaan)
            ->with('success', 'Permintaan barang berhasil disetujui.');
    }

    public function reject(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $validated = $request->validate([
            'alasan_tolak' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'alasan_tolak.required' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($permintaan->status !== Permintaan::STATUS_PENDING) {
            return back()->with('error', 'Hanya permintaan berstatus Pending yang dapat ditolak.');
        }

        $permintaan->update([
            'status' => Permintaan::STATUS_DITOLAK,
            'alasan_tolak' => $validated['alasan_tolak'],
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        return redirect()->route('permintaans.show', $permintaan)
            ->with('success', 'Permintaan barang telah ditolak.');
    }

    public function handover(Request $request, Permintaan $permintaan): RedirectResponse
    {
        $error = DB::transaction(function () use ($request, $permintaan): ?string {
            $locked = Permintaan::with('details')->lockForUpdate()->findOrFail($permintaan->id);

            if ($locked->status !== Permintaan::STATUS_DISETUJUI) {
                return 'Hanya permintaan berstatus Disetujui yang dapat diserahkan.';
            }

            $lockedBarangs = [];
            foreach ($locked->details as $detail) {
                $barang = Barang::lockForUpdate()->findOrFail($detail->barang_id);

                if ($detail->jumlah_permintaan > $barang->stok) {
                    return "Penyerahan dibatalkan: stok {$barang->nama_barang} tidak mencukupi (tersedia: {$barang->stok} {$barang->satuan}, diminta: {$detail->jumlah_permintaan} {$barang->satuan}).";
                }

                $lockedBarangs[] = [$barang, $detail];
            }

            foreach ($lockedBarangs as [$barang, $detail]) {
                $stokSebelum = $barang->stok;
                $stokSesudah = $stokSebelum - $detail->jumlah_permintaan;

                $barang->update(['stok' => $stokSesudah]);

                MutasiStok::create([
                    'barang_id' => $barang->id,
                    'user_id' => $request->user()->id,
                    'permintaan_id' => $locked->id,
                    'jenis_mutasi' => MutasiStok::JENIS_KELUAR,
                    'jumlah' => $detail->jumlah_permintaan,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'tanggal_mutasi' => now()->toDateString(),
                    'keterangan' => "Penyerahan permintaan {$locked->kode_permintaan}",
                ]);
            }

            $locked->update([
                'status' => Permintaan::STATUS_DISERAHKAN,
                'handed_over_by' => $request->user()->id,
                'handed_over_at' => now(),
            ]);

            return null;
        });

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return redirect()->route('permintaans.show', $permintaan)
            ->with('success', 'Barang berhasil diserahkan dan stok gudang telah diperbarui.');
    }
}
