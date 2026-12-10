<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\DetailTransaksi;
use App\Models\Inovasi;
use App\Models\Keranjang;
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
    public const BIAYA_ADMIN = 5000.00;

    /**
     * Halaman checkout. Dua mode:
     *  - langsung  : ?inovasi_id=...&kuantitas=... (tombol "Beli Sekarang")
     *  - keranjang : tanpa inovasi_id, mengambil item keranjang user (opsional ?pilih[]=id)
     */
    public function checkout(Request $request)
    {
        [$mode, $lines] = $this->resolveCheckoutLines($request);

        if ($lines->isEmpty()) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Keranjang Anda masih kosong. Tambahkan produk atau layanan terlebih dahulu.');
        }

        $subtotal        = (float) $lines->sum('subtotal');
        $biayaAdmin      = self::BIAYA_ADMIN;
        $totalHarga      = $subtotal + $biayaAdmin;
        $rekeningBluList = RekeningBlu::where('is_active', true)->get();
        $user            = Auth::user();

        return view('marketplace.checkout', compact(
            'mode',
            'lines',
            'subtotal',
            'biayaAdmin',
            'totalHarga',
            'rekeningBluList',
            'user'
        ));
    }

    public function storeCheckout(Request $request)
    {
        $validated = $request->validate([
            'mode'              => 'required|in:langsung,keranjang',
            'inovasi_id'        => 'required_if:mode,langsung|nullable|uuid|exists:inovasi,id',
            'kuantitas'         => 'required_if:mode,langsung|nullable|integer|min:1|max:100',
            'pilih'             => 'nullable|array',
            'pilih.*'           => 'uuid',
            'rekening_blu_id'   => 'nullable|uuid|exists:rekening_blu,id',
            'metode_pembayaran' => 'nullable|string|max:100',
            'catatan_pembeli'   => 'nullable|string|max:1000',
            'bukti_pembayaran'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        [$mode, $lines] = $this->resolveCheckoutLines($request);

        if ($lines->isEmpty()) {
            return redirect()->route('keranjang.index')
                ->with('error', 'Tidak ada item yang dapat di-checkout.');
        }

        $rekeningId = $validated['rekening_blu_id']
            ?? RekeningBlu::where('is_active', true)->value('id');

        $subtotal   = (float) $lines->sum('subtotal');
        $biayaAdmin = self::BIAYA_ADMIN;
        $totalHarga = $subtotal + $biayaAdmin;

        $buktiPath = $request->hasFile('bukti_pembayaran')
            ? $request->file('bukti_pembayaran')->store('dokumen/bukti-bayar', 'public')
            : null;

        $transaksi = DB::transaction(function () use (
            $mode,
            $lines,
            $rekeningId,
            $validated,
            $subtotal,
            $biayaAdmin,
            $totalHarga,
            $buktiPath
        ) {
            $nomorOrder = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $trx = Transaksi::create([
                'pembeli_id'           => Auth::id(),
                'nomor_order'          => $nomorOrder,
                'subtotal'             => $subtotal,
                'biaya_admin'          => $biayaAdmin,
                'total_harga'          => $totalHarga,
                'metode_pembayaran'    => $validated['metode_pembayaran'] ?? 'Transfer Bank BLU',
                'status_pembayaran'    => 'menunggu_pembayaran',
                'rekening_blu_id'      => $rekeningId,
                'catatan_pembeli'      => $validated['catatan_pembeli'] ?? null,
                'url_bukti_pembayaran' => $buktiPath,
                'batas_waktu_bayar'    => now()->addDay(),
            ]);

            foreach ($lines as $line) {
                $inovasi = $line['inovasi'];

                $detail = DetailTransaksi::create([
                    'transaksi_id'         => $trx->id,
                    'inovasi_id'           => $inovasi->id,
                    'judul_saat_transaksi' => $inovasi->judul,
                    'tipe_item'            => $inovasi->tipe_item,
                    'kuantitas'            => $line['kuantitas'],
                    'harga_saat_transaksi' => $line['harga'],
                    'subtotal'             => $line['subtotal'],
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
            }

            // Item keranjang yang sudah di-checkout dihapus
            if ($mode === 'keranjang') {
                Keranjang::where('user_id', Auth::id())
                    ->whereIn('id', $lines->pluck('keranjang_id')->filter()->all())
                    ->delete();
            }

            AuditLog::create([
                'user_id'    => Auth::id(),
                'user_name'  => Auth::user()->name,
                'user_role'  => Auth::user()->role,
                'aksi'       => 'INSERT',
                'nama_tabel' => 'transaksi',
                'record_id'  => $trx->id,
                'nilai_baru' => ['nomor_order' => $nomorOrder, 'total_harga' => $totalHarga, 'jumlah_item' => $lines->count()],
                'deskripsi'  => 'Pembuatan order baru ' . $nomorOrder . ' (' . $lines->count() . ' item, via ' . $mode . ')',
                'ip_address' => request()->ip(),
            ]);

            return $trx;
        });

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan ' . $transaksi->nomor_order . ' berhasil dibuat. Silakan selesaikan pembayaran ke Rekening BLU PNJ.');
    }

    /**
     * Susun baris checkout dari mode langsung (1 inovasi) atau dari keranjang user.
     *
     * @return array{0: string, 1: \Illuminate\Support\Collection}
     */
    private function resolveCheckoutLines(Request $request): array
    {
        if ($request->filled('inovasi_id') && $request->input('mode', 'langsung') === 'langsung') {
            $inovasi = Inovasi::where('is_published', true)
                ->whereNotNull('harga_jual')
                ->find($request->input('inovasi_id'));

            if (! $inovasi) {
                return ['langsung', collect()];
            }

            $qty   = max(1, min(100, (int) $request->input('kuantitas', 1)));
            $harga = (float) $inovasi->harga_jual;

            return ['langsung', collect([[
                'keranjang_id' => null,
                'inovasi'      => $inovasi,
                'kuantitas'    => $qty,
                'harga'        => $harga,
                'subtotal'     => $harga * $qty,
            ]])];
        }

        $pilih = array_filter((array) $request->input('pilih', []));

        $lines = Keranjang::where('user_id', Auth::id())
            ->when(! empty($pilih), fn ($q) => $q->whereIn('id', $pilih))
            ->with('inovasi')
            ->latest()
            ->get()
            ->filter(fn ($row) => $row->inovasi && $row->inovasi->is_published && $row->inovasi->harga_jual !== null)
            ->map(fn ($row) => [
                'keranjang_id' => $row->id,
                'inovasi'      => $row->inovasi,
                'kuantitas'    => (int) $row->kuantitas,
                'harga'        => (float) $row->inovasi->harga_jual,
                'subtotal'     => (float) $row->inovasi->harga_jual * (int) $row->kuantitas,
            ])
            ->values();

        return ['keranjang', $lines];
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

    public function show(string $id)
    {
        $transaksi = Transaksi::where('pembeli_id', Auth::id())
            ->with(['pembeli', 'rekeningBlu', 'dikonfirmasiOleh', 'items.inovasi', 'items.jadwal'])
            ->findOrFail($id);

        return view('profile.pesanan-detail', compact('transaksi'));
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
