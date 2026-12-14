<?php

namespace App\Http\Controllers;

use App\Models\Inovasi;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return match ($user->role) {
            'dosen', 'mahasiswa' => $this->dashboardPengaju($user),
            'p3m'                => $this->dashboardP3m($user),
            'rtpu'               => $this->dashboardRtpu($user),
            'pimpinan'           => $this->dashboardPimpinan($user),
            'eksternal'          => $this->dashboardEksternal($user),
            default              => redirect()->route('login'),
        };
    }

    private function dashboardPengaju(User $user)
    {
        $inovasiQuery = Inovasi::where('pengaju_id', $user->id);

        $stats = [
            'total'         => (clone $inovasiQuery)->count(),
            'lolos'         => (clone $inovasiQuery)->where('status_kurasi', 'lolos_p3m')->count(),
            'published'     => (clone $inovasiQuery)->where('is_published', true)->count(),
            'total_pesanan' => Transaksi::where('pembeli_id', $user->id)->count(),
            'pesanan_aktif' => Transaksi::where('pembeli_id', $user->id)
                ->whereIn('status_pembayaran', ['menunggu_pembayaran', 'lunas'])
                ->count(),
        ];

        $inovasiList = (clone $inovasiQuery)->latest()->get();
        $transaksiList = Transaksi::where('pembeli_id', $user->id)
            ->latest()
            ->get();

        $inovasis    = $inovasiList;
        $transaksis  = $transaksiList;
        $notifikasis = $user->notifikasi()->latest('created_at')->take(5)->get();

        return view('dashboard.pengaju', compact('user', 'stats', 'inovasiList', 'transaksiList', 'inovasis', 'transaksis', 'notifikasis'));
    }

    public function pengajuRiwayat()
    {
        $user          = Auth::user();
        $inovasiList   = Inovasi::where('pengaju_id', $user->id)->latest()->get();
        $transaksiList = Transaksi::where('pembeli_id', $user->id)->with(['items', 'rekeningBlu'])->latest()->get();

        return view('dashboard.pengaju-riwayat', compact('user', 'inovasiList', 'transaksiList'));
    }

    private function dashboardP3m(User $user)
    {
        $stats = [
            'total'    => Inovasi::count(),
            'menunggu' => Inovasi::where('status_kurasi', 'menunggu_validasi')->count(),
            'revisi'   => Inovasi::where('status_kurasi', 'revisi')->count(),
            'lolos'    => Inovasi::where('status_kurasi', 'lolos_p3m')->count(),
            'ditolak'  => Inovasi::where('status_kurasi', 'ditolak')->count(),
        ];

        $antrian = Inovasi::whereIn('status_kurasi', ['menunggu_validasi', 'revisi'])
            ->with('pengaju')
            ->latest()
            ->get();

        $riwayat = Inovasi::whereIn('status_kurasi', ['lolos_p3m', 'ditolak'])
            ->with(['pengaju', 'kurator'])
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.p3m', compact('user', 'stats', 'antrian', 'riwayat'));
    }

    private function dashboardRtpu(User $user)
    {
        $stats = [
            'akun_menunggu'    => User::where('role', 'eksternal')
                ->where('status_verifikasi', 'menunggu')
                ->count(),
            'siap_publikasi'   => Inovasi::where('status_kurasi', 'lolos_p3m')
                ->whereNotNull('harga_jual')
                ->where('is_published', false)
                ->count(),
            'transaksi_lunas'  => Transaksi::where('status_pembayaran', 'lunas')->count(),
            'jadwal_pending'   => \App\Models\PenjadwalanJasa::where('status_jadwal', 'menunggu_jadwal')->count(),
        ];

        $akunMenunggu = User::where('role', 'eksternal')
            ->where('status_verifikasi', 'menunggu')
            ->latest()
            ->get();

        $siapPublikasi = Inovasi::where('status_kurasi', 'lolos_p3m')
            ->whereNotNull('harga_jual')
            ->where('is_published', false)
            ->with('pengaju')
            ->latest()
            ->get();

        $sudahPublikasi = Inovasi::where('status_kurasi', 'lolos_p3m')
            ->whereNotNull('harga_jual')
            ->where('is_published', true)
            ->with('pengaju')
            ->latest('dipublikasi_pada')
            ->get();

        $jadwalPending = \App\Models\PenjadwalanJasa::where('status_jadwal', 'menunggu_jadwal')
            ->with(['detailTransaksi.transaksi.pembeli', 'detailTransaksi.inovasi'])
            ->latest()
            ->get();

        $jadwalTerjadwal = \App\Models\PenjadwalanJasa::where('status_jadwal', 'terjadwal')
            ->with(['detailTransaksi.transaksi.pembeli', 'detailTransaksi.inovasi'])
            ->orderBy('waktu_mulai')
            ->get();

        return view('dashboard.rtpu', compact(
            'user',
            'stats',
            'akunMenunggu',
            'siapPublikasi',
            'sudahPublikasi',
            'jadwalPending',
            'jadwalTerjadwal'
        ));
    }

    private function dashboardPimpinan(User $user)
    {
        $stats = [
            'lolos_p3m'        => Inovasi::where('status_kurasi', 'lolos_p3m')->count(),
            'sudah_ada_harga'  => Inovasi::where('status_kurasi', 'lolos_p3m')->whereNotNull('harga_jual')->count(),
            'transaksi_lunas'  => Transaksi::where('status_pembayaran', 'lunas')->count(),
        ];

        $belumHarga = Inovasi::where('status_kurasi', 'lolos_p3m')
            ->whereNull('harga_jual')
            ->with('pengaju')
            ->latest()
            ->get();

        $sudahHarga = Inovasi::where('status_kurasi', 'lolos_p3m')
            ->whereNotNull('harga_jual')
            ->with('pengaju')
            ->latest()
            ->get();

        return view('dashboard.pimpinan', compact('user', 'stats', 'belumHarga', 'sudahHarga'));
    }

    private function dashboardEksternal(User $user)
    {
        $stats = [
            'total_pesanan'       => 0,
            'pesanan_aktif'       => 0,
            'menunggu_verifikasi' => 0,
            'jadwal_terjadwal'    => 0,
            'lunas'               => 0,
        ];
        $transaksiList   = collect();
        $jadwalMendatang = null;

        if ($user->status_verifikasi === 'disetujui') {
            $transaksiList = Transaksi::where('pembeli_id', $user->id)
                ->with(['items.inovasi', 'items.jadwal', 'rekeningBlu'])
                ->latest()
                ->get();

            $jadwals = $transaksiList->flatMap->items
                ->pluck('jadwal')
                ->filter();

            $jadwalMendatang = $jadwals
                ->where('status_jadwal', 'terjadwal')
                ->sortBy('waktu_mulai')
                ->first();

            $stats = [
                'total_pesanan'       => $transaksiList->count(),
                'pesanan_aktif'       => $transaksiList->whereIn('status_pembayaran', ['menunggu_pembayaran', 'lunas'])->count(),
                'menunggu_verifikasi' => $transaksiList->where('status_pembayaran', 'menunggu_pembayaran')->count(),
                'jadwal_terjadwal'    => $jadwals->where('status_jadwal', 'terjadwal')->count(),
                'lunas'               => $transaksiList->where('status_pembayaran', 'lunas')->count(),
            ];
        }

        $transaksis = $transaksiList;

        return view('dashboard.eksternal', compact('user', 'stats', 'transaksiList', 'transaksis', 'jadwalMendatang'));
    }
}
