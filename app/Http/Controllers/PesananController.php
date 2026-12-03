<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\DetailTransaksi;
use App\Models\Inovasi;
use App\Models\PenjadwalanJasa;
use App\Models\RekeningBlu;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * PesananController
 * Menangani halaman checkout, pembuatan order, riwayat pesanan pengguna, dan unggah bukti bayar BLU.
 */
class PesananController extends Controller
{
    public function checkout(Request $request)
    {
        $inovasi = null;
        if ($request->filled('inovasi_id')) {
            $inovasi = Inovasi::where('is_published', true)->find($request->inovasi_id);
        }
        if (! $inovasi) {
            $inovasi = Inovasi::where('is_published', true)
                ->whereNotNull('harga_jual')
                ->latest('dipublikasi_pada')
                ->first();
        }

        $rekeningBluList = RekeningBlu::where('is_active', true)->get();

        return view('marketplace.checkout', compact('inovasi', 'rekeningBluList'));
    }

    public function storeCheckout(Request $request)
    {
        $validated = $request->validate([
            'inovasi_id'        => 'required|uuid|exists:inovasi,id',
            'kuantitas'         => 'required|integer|min:1|max:100',
            'rekening_blu_id'   => 'nullable|uuid|exists:rekening_blu,id',
            'metode_pembayaran' => 'nullable|string|max:100',
            'catatan_pembeli'   => 'nullable|string|max:1000',
        ]);

        $inovasi = Inovasi::where('is_published', true)->findOrFail($validated['inovasi_id']);
        $rekeningId = $validated['rekening_blu_id']
            ?? RekeningBlu::where('is_active', true)->value('id');

        $hargaSatuan = (float) ($inovasi->harga_jual ?? 0);
        $kuantitas   = (int) $validated['kuantitas'];
        $subtotal    = $hargaSatuan * $kuantitas;
        $biayaAdmin  = 5000.00;
        $totalHarga  = $subtotal + $biayaAdmin;

        $transaksi = DB::transaction(function () use (
            $inovasi,
            $rekeningId,
            $validated,
            $hargaSatuan,
            $kuantitas,
            $subtotal,
            $biayaAdmin,
            $totalHarga
        ) {
            $nomorOrder = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $trx = Transaksi::create([
                'pembeli_id'        => Auth::id(),
                'nomor_order'       => $nomorOrder,
                'subtotal'          => $subtotal,
                'biaya_admin'       => $biayaAdmin,
                'total_harga'       => $totalHarga,
                'metode_pembayaran' => $validated['metode_pembayaran'] ?? 'Transfer Bank BLU',
                'status_pembayaran' => 'menunggu_pembayaran',
                'rekening_blu_id'   => $rekeningId,
                'catatan_pembeli'   => $validated['catatan_pembeli'] ?? null,
                'batas_waktu_bayar' => now()->addDay(),
            ]);

            $detail = DetailTransaksi::create([
                'transaksi_id'         => $trx->id,
                'inovasi_id'           => $inovasi->id,
                'judul_saat_transaksi' => $inovasi->judul,
                'tipe_item'            => $inovasi->tipe_item,
                'kuantitas'            => $kuantitas,
                'harga_saat_transaksi' => $hargaSatuan,
                'subtotal'             => $subtotal,
                'catatan'              => $validated['catatan_pembeli'] ?? null,
            ]);

            if ($inovasi->tipe_item === 'jasa') {
                PenjadwalanJasa::create([
                    'detail_transaksi_id' => $detail->id,
                    'waktu_mulai'         => now()->addDays(2)->setTime(9, 0),
                    'waktu_selesai'       => now()->addDays(2)->setTime(11, 0),
                    'status_jadwal'       => 'menunggu_jadwal',
                ]);
            }

            AuditLog::create([
                'user_id'    => Auth::id(),
                'user_name'  => Auth::user()->name,
                'user_role'  => Auth::user()->role,
                'aksi'       => 'INSERT',
                'nama_tabel' => 'transaksi',
                'record_id'  => $trx->id,
                'nilai_baru' => ['nomor_order' => $nomorOrder, 'total_harga' => $totalHarga],
                'deskripsi'  => 'Pembuatan order baru ' . $nomorOrder . ' untuk ' . $inovasi->judul,
                'ip_address' => request()->ip(),
            ]);

            return $trx;
        });

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan ' . $transaksi->nomor_order . ' berhasil dibuat. Silakan selesaikan pembayaran ke Rekening BLU PNJ.');
    }

    public function index()
    {
        $user = Auth::user();
        $transaksiList = $user
            ? Transaksi::where('pembeli_id', $user->id)
                ->with(['items.inovasi', 'items.jadwal', 'rekeningBlu'])
                ->latest()
                ->get()
            : collect();

        return view('profile.pesanan', compact('user', 'transaksiList'));
    }

    public function uploadBukti(Request $request, string $id)
    {
        $trx = Transaksi::where('pembeli_id', Auth::id())->findOrFail($id);

        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $path = $request->file('bukti_pembayaran')->store('dokumen/bukti-bayar', 'public');
        $trx->update(['url_bukti_pembayaran' => $path]);

        return redirect()->route('pesanan.index')
            ->with('success', 'Bukti pembayaran untuk order ' . $trx->nomor_order . ' berhasil diunggah dan menunggu konfirmasi RTPU.');
    }
}
