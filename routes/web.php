<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HargaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InovasiController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\KurasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\RtpuController;
use Illuminate\Support\Facades\Route;

// ─── Halaman Utama & Katalog Publik ──────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/beranda', [HomeController::class, 'index'])->name('preview.beranda');

Route::get('/katalog', [MarketplaceController::class, 'index'])->name('preview.katalog');
Route::get('/katalog-inovasi', [MarketplaceController::class, 'produk'])->name('katalog.produk');
Route::get('/layanan-lab', [MarketplaceController::class, 'layananLab'])->name('katalog.lab');

Route::prefix('marketplace')->name('marketplace.')->group(function () {
    Route::get('/', [MarketplaceController::class, 'index'])->name('index');
    Route::get('/{id}', [MarketplaceController::class, 'show'])->name('show');
});

Route::get('/detail-produk/{id?}', [MarketplaceController::class, 'show'])->name('preview.detail-produk');
Route::get('/detail-produk-po/{id?}', [MarketplaceController::class, 'showPo'])->name('preview.detail-produk-po');

Route::view('/tentang-kami', 'pages.tentang-kami')->name('preview.tentang-kami');
Route::view('/bantuan', 'pages.bantuan')->name('preview.bantuan');
Route::view('/preview-404', 'errors.404')->name('preview.404');

// ─── Auth (Eksternal, SSO Kampus, & Registrasi KYC) ─────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/sso', [AuthController::class, 'showSso'])->name('sso.login')->middleware('guest');
Route::post('/sso', [AuthController::class, 'ssoLogin'])->name('sso.post');
Route::get('/login-sso', [AuthController::class, 'showSso'])->name('login.sso')->middleware('guest');
Route::post('/login-sso', [AuthController::class, 'ssoLogin'])->name('login.sso.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/register/personal', [AuthController::class, 'registerPersonal'])->name('register.personal.post');
Route::post('/register/perusahaan', [AuthController::class, 'registerPerusahaan'])->name('register.perusahaan.post');

// ─── Halaman Publik & Katalog ──────────────────────────────────────────────────

// ─── Authenticated Routes (Backend Terintegrasi PostgreSQL) ──────────────────
Route::middleware(['auth', 'nocache'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Checkout & Upload Bukti Pembayaran (Semua user terautentikasi)
    // Keranjang & Checkout (wajib login; tamu diarahkan ke halaman login/daftar)
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang', [KeranjangController::class, 'store'])->name('keranjang.store');
    Route::patch('/keranjang/{id}', [KeranjangController::class, 'update'])->name('keranjang.update');
    Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');

    Route::get('/checkout', [PesananController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout', [PesananController::class, 'storeCheckout'])->name('checkout.store');
    Route::get('/profil-pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/profil-pesanan/{id}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::post('/profil-pesanan/{id}/bukti', [PesananController::class, 'uploadBukti'])->name('pesanan.bukti');

    // Riwayat Dosen & Mahasiswa
    Route::get('/pengaju/riwayat', [DashboardController::class, 'pengajuRiwayat'])
        ->middleware('role:dosen,mahasiswa')
        ->name('pengaju.riwayat');

    // ── PENGAJUAN INOVASI (Diatur oleh Matriks Role: modul `pengajuan`) ───────
    Route::middleware('module:pengajuan')->prefix('inovasi')->name('inovasi.')->group(function () {
        Route::get('/ajukan', [InovasiController::class, 'create'])->name('create');
        Route::post('/ajukan', [InovasiController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [InovasiController::class, 'edit'])->name('edit');
        Route::put('/{id}', [InovasiController::class, 'update'])->name('update');
        Route::delete('/{id}', [InovasiController::class, 'destroy'])->name('destroy');
    });
    Route::get('/p3m/ajukan', [InovasiController::class, 'p3mAjukan'])
        ->middleware('module:pengajuan')
        ->name('p3m.ajukan');

    // Detail inovasi bisa dilihat semua role internal
    Route::get('/inovasi/{id}', [InovasiController::class, 'show'])
        ->middleware('role:dosen,mahasiswa,p3m,rtpu,pimpinan')
        ->name('inovasi.show');

    // ── KURASI (Diatur oleh Matriks Role: modul `kurasi`) ─────────────────────
    Route::middleware('module:kurasi')->prefix('kurasi')->name('kurasi.')->group(function () {
        Route::get('/{id}', [KurasiController::class, 'show'])->name('show');
        Route::post('/{id}/setujui', [KurasiController::class, 'setujui'])->name('setujui');
        Route::post('/{id}/revisi', [KurasiController::class, 'revisi'])->name('revisi');
        Route::post('/{id}/tolak', [KurasiController::class, 'tolak'])->name('tolak');
    });

    // ── PENETAPAN HARGA (Diatur oleh Matriks Role: modul `hpp`) ───────────────
    Route::middleware('module:hpp')->prefix('harga')->name('harga.')->group(function () {
        Route::get('/', [HargaController::class, 'index'])->name('index');
        Route::get('/{id}/tetapkan', [HargaController::class, 'form'])->name('form');
        Route::post('/{id}/tetapkan', [HargaController::class, 'tetapkan'])->name('tetapkan');
    });

    // ── KELOLA RTPU & SUPERADMIN ──────────────────────────────────────────────
    Route::prefix('rtpu')->name('rtpu.')->group(function () {
        // Review & Kurasi Usulan Inovasi (modul `kurasi`)
        Route::middleware('module:kurasi')->group(function () {
            Route::get('/kurasi', [RtpuController::class, 'kurasiIndex'])->name('kurasi.index');
        });

        // Verifikasi akun eksternal (modul `kyc`)
        Route::middleware('module:kyc')->group(function () {
            Route::get('/kyc', [RtpuController::class, 'kyc'])->name('kyc');
            Route::get('/verifikasi/{id}', [RtpuController::class, 'detailAkun'])->name('verifikasi.detail');
            Route::post('/verifikasi/{id}/setujui', [RtpuController::class, 'setujuiAkun'])->name('verifikasi.setujui');
            Route::post('/verifikasi/{id}/tolak', [RtpuController::class, 'tolakAkun'])->name('verifikasi.tolak');
        });

        // Manajemen etalase, pesanan & jadwal (modul `etalase`)
        Route::middleware('module:etalase')->group(function () {
            Route::get('/tambah-produk', [RtpuController::class, 'tambahProduk'])->name('tambah-produk');
            Route::get('/publikasi', [RtpuController::class, 'publikasiList'])->name('publikasi.index');
            Route::get('/publikasi/{id}', [RtpuController::class, 'formPublikasi'])->name('publikasi.form');
            Route::post('/publikasi/{id}', [RtpuController::class, 'publikasi'])->name('publikasi.simpan');

            Route::get('/pesanan', [RtpuController::class, 'pesananIndex'])->name('pesanan.index');
            Route::get('/pesanan/{id}', [RtpuController::class, 'pesananShow'])->name('pesanan.show');
            Route::post('/transaksi/{id}/konfirmasi', [RtpuController::class, 'konfirmasiPembayaran'])->name('transaksi.konfirmasi');
            Route::get('/jadwal/{detailId}/form', [RtpuController::class, 'formJadwal'])->name('jadwal.form');
            Route::post('/jadwal/{detailId}', [RtpuController::class, 'simpanJadwal'])->name('jadwal.simpan');
            Route::post('/jadwal/{jadwalId}/selesai', [RtpuController::class, 'selesaiJadwal'])->name('jadwal.selesai');
        });

        // Pengaturan Role & Permissions (selalu khusus Admin RTPU)
        Route::middleware('role:rtpu')->group(function () {
            Route::get('/roles', [RtpuController::class, 'roles'])->name('roles');
            Route::post('/roles', [RtpuController::class, 'simpanRoles'])->name('roles.simpan');
        });
    });

    // ── LAPORAN KEUANGAN & ANALITIK (Diatur oleh Matriks Role: modul `laporan`)
    Route::middleware('module:laporan')->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/transaksi', [LaporanController::class, 'transaksi'])->name('transaksi');
        Route::get('/export-csv', [LaporanController::class, 'exportCsv'])->name('export');
    });
});

// ─── Kompatibilitas Link Preview Dashboard (Terproteksi Auth & RolePermissions) ─
Route::middleware(['auth', 'nocache'])->prefix('preview-dashboard')->group(function () {
    Route::get('/pimpinan', fn () => redirect()->route('dashboard'))->middleware('role:pimpinan')->name('preview.pimpinan');
    Route::get('/pimpinan/transaksi', fn () => redirect()->route('laporan.transaksi'))->middleware('module:laporan')->name('preview.pimpinan.transaksi');
    Route::get('/pimpinan/harga', fn () => redirect()->route('harga.index'))->middleware('module:hpp')->name('preview.pimpinan.harga');
    Route::get('/pengaju/ajukan', fn () => view('dashboard.pengaju-ajukan'))->middleware('role:dosen,mahasiswa')->name('preview.pengaju.ajukan');
    Route::get('/pengaju/riwayat', fn () => redirect()->route('pengaju.riwayat'))->middleware('role:dosen,mahasiswa')->name('preview.pengaju.riwayat');
    Route::get('/rtpu/tambah-produk', fn () => redirect()->route('rtpu.tambah-produk'))->middleware('module:etalase')->name('preview.rtpu.tambah-produk');
    Route::get('/rtpu/publikasi', fn () => redirect()->route('rtpu.publikasi.index'))->middleware('module:etalase')->name('preview.rtpu.publikasi');
    Route::get('/rtpu/kyc', fn () => redirect()->route('rtpu.kyc'))->middleware('module:kyc')->name('preview.rtpu.kyc');
    Route::get('/superadmin/roles', fn () => redirect()->route('rtpu.roles'))->middleware('role:rtpu')->name('preview.superadmin.roles');
    Route::get('/p3m/ajukan', fn () => redirect()->route('p3m.ajukan'))->middleware('module:pengajuan')->name('preview.p3m.ajukan');

    Route::get('/{role}', function (string $role) {
        $user = auth()->user();
        $allowed = $role === $user->role
            || ($role === 'pengaju' && in_array($user->role, ['dosen', 'mahasiswa'], true));

        if (! $allowed) {
            return redirect()->route('dashboard')
                ->with('error', 'Akses tidak diizinkan untuk role tersebut.');
        }

        return redirect()->route('dashboard');
    })->name('preview.dashboard.role');
});
