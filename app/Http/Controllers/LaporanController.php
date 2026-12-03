<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Inovasi;
use App\Models\PenjadwalanJasa;
use App\Models\RekeningBlu;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * LaporanController
 * Menyediakan halaman Laporan Keuangan BLU & Analitik Sistem untuk RTPU dan Pimpinan.
 */
class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$startDate, $endDate, $status] = $this->parseFilters($request);

        // Query dasar transaksi dalam rentang tanggal
        $trxBaseQuery = Transaksi::query()
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate->copy()->startOfDay()))
            ->when($endDate, fn ($q) => $q->where('created_at', '<=', $endDate->copy()->endOfDay()));

        $lunasQuery = (clone $trxBaseQuery)->where('status_pembayaran', 'lunas');

        // ── Ringkasan Keuangan Utama ─────────────────────────────────────────
        $totalPendapatan = (float) (clone $lunasQuery)->sum('total_harga');
        $totalSubtotal   = (float) (clone $lunasQuery)->sum('subtotal');
        $totalBiayaAdmin = (float) (clone $lunasQuery)->sum('biaya_admin');
        $jumlahLunas     = (clone $lunasQuery)->count();

        $jumlahPending = (clone $trxBaseQuery)->where('status_pembayaran', 'menunggu_pembayaran')->count();
        $nilaiPending  = (float) (clone $trxBaseQuery)->where('status_pembayaran', 'menunggu_pembayaran')->sum('total_harga');

        // Breakdown pendapatan Produk Fisik vs Layanan Jasa + Estimasi Margin (Harga Jual - HPP)
        $detailLunas = DetailTransaksi::query()
            ->join('transaksi', 'detail_transaksi.transaksi_id', '=', 'transaksi.id')
            ->leftJoin('inovasi', 'detail_transaksi.inovasi_id', '=', 'inovasi.id')
            ->where('transaksi.status_pembayaran', 'lunas')
            ->when($startDate, fn ($q) => $q->where('transaksi.created_at', '>=', $startDate->copy()->startOfDay()))
            ->when($endDate, fn ($q) => $q->where('transaksi.created_at', '<=', $endDate->copy()->endOfDay()))
            ->select([
                'detail_transaksi.tipe_item',
                'detail_transaksi.kuantitas',
                'detail_transaksi.harga_saat_transaksi',
                'detail_transaksi.subtotal',
                'detail_transaksi.judul_saat_transaksi',
                'detail_transaksi.inovasi_id',
                'inovasi.hpp',
            ])
            ->get();

        $pendapatanProduk = (float) $detailLunas->where('tipe_item', 'produk_fisik')->sum('subtotal');
        $pendapatanJasa   = (float) $detailLunas->where('tipe_item', 'jasa')->sum('subtotal');

        $estimasiMargin = (float) $detailLunas->sum(function ($row) {
            $hpp = (float) ($row->hpp ?? 0);
            return ((float) $row->harga_saat_transaksi - $hpp) * (int) $row->kuantitas;
        });

        // ── Tren Pendapatan Bulanan (6 Bulan Terakhir, PostgreSQL) ───────────
        $sixMonthsAgo = now()->subMonths(5)->startOfMonth();
        $monthlyRaw = Transaksi::query()
            ->where('status_pembayaran', 'lunas')
            ->where('created_at', '>=', $sixMonthsAgo)
            ->selectRaw("TO_CHAR(created_at, 'YYYY-MM') as bulan, SUM(total_harga) as total, COUNT(*) as jumlah")
            ->groupByRaw("TO_CHAR(created_at, 'YYYY-MM')")
            ->orderByRaw("TO_CHAR(created_at, 'YYYY-MM')")
            ->get()
            ->keyBy('bulan');

        $trenBulanan = collect();
        for ($i = 5; $i >= 0; $i--) {
            $dt  = now()->subMonths($i);
            $key = $dt->format('Y-m');
            $row = $monthlyRaw->get($key);
            $trenBulanan->push([
                'label'  => $dt->translatedFormat('M Y'),
                'total'  => (float) ($row->total ?? 0),
                'jumlah' => (int) ($row->jumlah ?? 0),
            ]);
        }
        $maxTren = max(1, (float) $trenBulanan->max('total'));

        // ── Breakdown Rekening BLU ───────────────────────────────────────────
        $rekeningStats = RekeningBlu::query()
            ->withCount(['transaksi as jumlah_lunas' => function ($q) use ($startDate, $endDate) {
                $q->where('status_pembayaran', 'lunas')
                  ->when($startDate, fn ($qq) => $qq->where('created_at', '>=', $startDate->copy()->startOfDay()))
                  ->when($endDate, fn ($qq) => $qq->where('created_at', '<=', $endDate->copy()->endOfDay()));
            }])
            ->withSum(['transaksi as total_masuk' => function ($q) use ($startDate, $endDate) {
                $q->where('status_pembayaran', 'lunas')
                  ->when($startDate, fn ($qq) => $qq->where('created_at', '>=', $startDate->copy()->startOfDay()))
                  ->when($endDate, fn ($qq) => $qq->where('created_at', '<=', $endDate->copy()->endOfDay()));
            }], 'total_harga')
            ->get();

        // ── Top 5 Inovasi / Jasa Berdasarkan Pendapatan ──────────────────────
        $topInovasi = $detailLunas
            ->groupBy('inovasi_id')
            ->map(function ($rows) {
                $first = $rows->first();
                return [
                    'judul'     => $first->judul_saat_transaksi,
                    'tipe_item' => $first->tipe_item,
                    'terjual'   => (int) $rows->sum('kuantitas'),
                    'omzet'     => (float) $rows->sum('subtotal'),
                ];
            })
            ->sortByDesc('omzet')
            ->take(5)
            ->values();

        // ── Analitik Operasional Inovasi & Jadwal ────────────────────────────
        $analitikInovasi = [
            'total'             => Inovasi::count(),
            'menunggu_validasi' => Inovasi::where('status_kurasi', 'menunggu_validasi')->count(),
            'revisi'            => Inovasi::where('status_kurasi', 'revisi')->count(),
            'lolos_p3m'         => Inovasi::where('status_kurasi', 'lolos_p3m')->count(),
            'published'         => Inovasi::where('is_published', true)->count(),
        ];

        $analitikJadwal = [
            'menunggu_jadwal' => PenjadwalanJasa::where('status_jadwal', 'menunggu_jadwal')->count(),
            'terjadwal'       => PenjadwalanJasa::where('status_jadwal', 'terjadwal')->count(),
            'selesai'         => PenjadwalanJasa::where('status_jadwal', 'selesai')->count(),
        ];

        // ── Tabel Rincian Transaksi ──────────────────────────────────────────
        $transaksiList = (clone $trxBaseQuery)
            ->when($status !== 'semua', fn ($q) => $q->where('status_pembayaran', $status))
            ->with(['pembeli', 'rekeningBlu'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('laporan.index', compact(
            'totalPendapatan',
            'totalSubtotal',
            'totalBiayaAdmin',
            'jumlahLunas',
            'jumlahPending',
            'nilaiPending',
            'pendapatanProduk',
            'pendapatanJasa',
            'estimasiMargin',
            'trenBulanan',
            'maxTren',
            'rekeningStats',
            'topInovasi',
            'analitikInovasi',
            'analitikJadwal',
            'transaksiList',
            'status'
        ));
    }

    /**
     * Ekspor rincian transaksi keuangan ke format CSV (kompatibel Excel).
     */
    public function exportCsv(Request $request)
    {
        [$startDate, $endDate, $status] = $this->parseFilters($request);

        $rows = Transaksi::query()
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate->copy()->startOfDay()))
            ->when($endDate, fn ($q) => $q->where('created_at', '<=', $endDate->copy()->endOfDay()))
            ->when($status !== 'semua', fn ($q) => $q->where('status_pembayaran', $status))
            ->with(['pembeli', 'rekeningBlu'])
            ->latest()
            ->get();

        $filename = 'laporan-keuangan-pnj-prime-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter dengan benar
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Nomor Order',
                'Tanggal',
                'Pembeli',
                'Email Pembeli',
                'Bank BLU',
                'No Rekening BLU',
                'Subtotal (Rp)',
                'Biaya Admin (Rp)',
                'Total Harga (Rp)',
                'Status Pembayaran',
            ]);

            foreach ($rows as $trx) {
                fputcsv($out, [
                    $trx->nomor_order,
                    $trx->created_at?->format('Y-m-d H:i:s'),
                    $trx->pembeli?->name ?? '-',
                    $trx->pembeli?->email ?? '-',
                    $trx->rekeningBlu?->nama_bank ?? '-',
                    $trx->rekeningBlu?->nomor_rekening ?? '-',
                    $trx->subtotal,
                    $trx->biaya_admin,
                    $trx->total_harga,
                    $trx->status_pembayaran,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function parseFilters(Request $request): array
    {
        $startDate = $request->filled('start_date') ? Carbon::parse($request->start_date) : null;
        $endDate   = $request->filled('end_date') ? Carbon::parse($request->end_date) : null;
        $status    = $request->get('status', 'semua');

        if (! in_array($status, ['semua', 'lunas', 'menunggu_pembayaran', 'gagal', 'dibatalkan'], true)) {
            $status = 'semua';
        }

        return [$startDate, $endDate, $status];
    }

    /**
     * Halaman Rekapitulasi Transaksi & Keuangan Pimpinan (Tampilan Baru).
     */
    public function transaksi(Request $request)
    {
        [$startDate, $endDate, $status] = $this->parseFilters($request);

        $transaksiList = Transaksi::query()
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate->copy()->startOfDay()))
            ->when($endDate, fn ($q) => $q->where('created_at', '<=', $endDate->copy()->endOfDay()))
            ->when($status !== 'semua', fn ($q) => $q->where('status_pembayaran', $status))
            ->with(['pembeli', 'rekeningBlu', 'items'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalPendapatan = (float) Transaksi::where('status_pembayaran', 'lunas')->sum('total_harga');
        $jumlahLunas     = Transaksi::where('status_pembayaran', 'lunas')->count();
        $jumlahPending   = Transaksi::where('status_pembayaran', 'menunggu_pembayaran')->count();

        return view('dashboard.pimpinan-transaksi', compact(
            'transaksiList',
            'totalPendapatan',
            'jumlahLunas',
            'jumlahPending',
            'status'
        ));
    }
}
