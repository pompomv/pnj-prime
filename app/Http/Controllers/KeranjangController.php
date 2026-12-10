<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use App\Models\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Keranjang belanja per pengguna (disimpan di PostgreSQL, tabel `keranjang`).
 */
class KeranjangController extends Controller
{
    public function index()
    {
        $items = Keranjang::where('user_id', Auth::id())
            ->with(['inovasi.pengaju'])
            ->latest()
            ->get()
            ->filter(fn ($row) => $row->inovasi !== null)
            ->values();

        $subtotal   = (float) $items->sum(fn ($row) => $row->subtotal);
        $totalQty   = (int) $items->sum('kuantitas');

        return view('marketplace.keranjang', compact('items', 'subtotal', 'totalQty'));
    }

    /**
     * Tombol di halaman detail: "Tambah ke Keranjang" atau "Beli Sekarang".
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'inovasi_id' => 'required|uuid|exists:inovasi,id',
            'kuantitas'  => 'nullable|integer|min:1|max:100',
            'aksi'       => 'nullable|in:keranjang,beli',
        ]);

        $inovasi = Inovasi::where('is_published', true)
            ->whereNotNull('harga_jual')
            ->findOrFail($validated['inovasi_id']);

        $qty = (int) ($validated['kuantitas'] ?? 1);

        if (($validated['aksi'] ?? 'keranjang') === 'beli') {
            return redirect()->route('checkout.index', [
                'inovasi_id' => $inovasi->id,
                'kuantitas'  => $qty,
            ]);
        }

        $row = Keranjang::firstOrNew([
            'user_id'    => Auth::id(),
            'inovasi_id' => $inovasi->id,
        ]);
        $row->kuantitas = min(100, (int) ($row->exists ? $row->kuantitas : 0) + $qty);
        $row->save();

        return redirect()->back()
            ->with('success', '"' . $inovasi->judul . '" (' . $qty . ' ' . ($inovasi->satuan ?: 'item') . ') berhasil ditambahkan ke keranjang.')
            ->with('cart_added', true);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'kuantitas' => 'required|integer|min:1|max:100',
        ]);

        $row = Keranjang::where('user_id', Auth::id())->findOrFail($id);
        $row->update(['kuantitas' => $validated['kuantitas']]);

        return redirect()->route('keranjang.index')->with('success', 'Jumlah item diperbarui.');
    }

    public function destroy(string $id)
    {
        $row = Keranjang::where('user_id', Auth::id())->with('inovasi')->findOrFail($id);
        $judul = $row->inovasi->judul ?? 'Item';
        $row->delete();

        return redirect()->route('keranjang.index')->with('success', '"' . $judul . '" dihapus dari keranjang.');
    }
}
