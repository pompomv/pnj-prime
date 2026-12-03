<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HargaController;
use App\Http\Controllers\InovasiController;
use App\Http\Controllers\KurasiController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\RtpuController;
use Illuminate\Support\Facades\Route;

// ─── Halaman Utama & Preview Front-End (Tanpa Login / DB Dulu) ───────────────
Route::redirect('/', '/beranda');

Route::view('/beranda', 'welcome')->name('preview.beranda');
Route::view('/katalog', 'marketplace.index')->name('preview.katalog');
Route::view('/detail-produk', 'marketplace.show')->name('preview.detail-produk');
Route::view('/detail-produk-po', 'marketplace.show-po')->name('preview.detail-produk-po');
Route::view('/checkout', 'marketplace.checkout')->name('preview.checkout');
Route::view('/profil-pesanan', 'profile.pesanan')->name('preview.profil-pesanan');
Route::view('/tentang-kami', 'pages.tentang-kami')->name('preview.tentang-kami');
Route::view('/bantuan', 'pages.bantuan')->name('preview.bantuan');
Route::view('/preview-404', 'errors.404')->name('preview.404');

// ─── Auth Preview ─────────────────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::view('/login-sso', 'auth.login-sso')->name('login.sso');
Route::view('/register', 'auth.register')->name('register');

Route::post('/register', function () {
    return redirect('/profil-pesanan');
});

Route::post('/login-sso', function () {
    return redirect('/preview-dashboard/pengaju');
});

// ─── Route Preview Dashboard Role Backend (Sementara) ─────────────────────────
Route::view('/preview-dashboard/pimpinan', 'dashboard.pimpinan')->name('preview.pimpinan');
Route::view('/preview-dashboard/pimpinan/transaksi', 'dashboard.pimpinan-transaksi')->name('preview.pimpinan.transaksi');
Route::view('/preview-dashboard/pengaju/ajukan', 'dashboard.pengaju-ajukan')->name('preview.pengaju.ajukan');
Route::view('/preview-dashboard/pengaju/riwayat', 'dashboard.pengaju-riwayat')->name('preview.pengaju.riwayat');

Route::view('/preview-dashboard/pimpinan/harga', 'dashboard.pimpinan-harga')->name('preview.pimpinan.harga');
Route::view('/preview-dashboard/rtpu/tambah-produk', 'dashboard.rtpu-tambah-produk')->name('preview.rtpu.tambah-produk');
Route::view('/preview-dashboard/rtpu/publikasi', 'dashboard.rtpu-publikasi')->name('preview.rtpu.publikasi');
Route::view('/preview-dashboard/rtpu/kyc', 'dashboard.rtpu-kyc')->name('preview.rtpu.kyc');
Route::view('/preview-dashboard/superadmin/roles', 'dashboard.superadmin-roles')->name('preview.superadmin.roles');

Route::view('/preview-dashboard/p3m/ajukan', 'dashboard.p3m-ajukan')->name('preview.p3m.ajukan');

Route::get('/preview-dashboard/{role}', function (string $role) {
    abort_unless(in_array($role, ['eksternal', 'pengaju', 'p3m', 'rtpu']), 404);

    $names = [
        'eksternal' => 'Budi Santoso (PT Rekayasa Presisi)',
        'pengaju' => 'Dr. Ahmad Fauzi, M.T.',
        'p3m' => 'Dr. Ratna Dewi, M.Sc. (Kurator P3M)',
        'rtpu' => 'Hendra Pratama, S.T. (Admin RTPU)',
    ];

    $dummyUser = new \App\Models\User([
        'name' => $names[$role],
        'email' => "{$role}@pnj.ac.id",
        'role' => $role,
    ]);
    $dummyUser->id = 1;

    return view("dashboard.{$role}", [
        'user' => $dummyUser,
        'stats' => [
            'total' => 12,
            'lolos' => 8,
            'published' => 5,
            'menunggu' => 4,
            'revisi' => 1,
            'ditolak' => 1,
            'pendapatan' => 148500000,
            'transaksi' => 24,
        ],
        'transaksis' => collect(),
        'inovasis' => collect(),
        'notifikasis' => collect(),
        'jadwals' => collect(),
        'users' => collect(),
    ]);
})->name('preview.dashboard.role');

// ─── Authenticated (Route Asli Tim Backend untuk Integrasi DB Nanti) ──────────
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── PENGAJUAN INOVASI (Dosen & Mahasiswa) ─────────────────────────────────
    Route::middleware('role:dosen,mahasiswa')->prefix('inovasi')->name('inovasi.')->group(function () {
        Route::get('/ajukan', [InovasiController::class, 'create'])->name('create');
        Route::post('/ajukan', [InovasiController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [InovasiController::class, 'edit'])->name('edit');
        Route::put('/{id}', [InovasiController::class, 'update'])->name('update');
        Route::delete('/{id}', [InovasiController::class, 'destroy'])->name('destroy');
    });

    Route::get('/inovasi/{id}', [InovasiController::class, 'show'])
        ->middleware('role:dosen,mahasiswa,p3m,rtpu,pimpinan')
        ->name('inovasi.show');

    // ── KURASI (P3M) ──────────────────────────────────────────────────────────
    Route::middleware('role:p3m')->prefix('kurasi')->name('kurasi.')->group(function () {
        Route::get('/{id}', [KurasiController::class, 'show'])->name('show');
        Route::post('/{id}/setujui', [KurasiController::class, 'setujui'])->name('setujui');
        Route::post('/{id}/revisi', [KurasiController::class, 'revisi'])->name('revisi');
        Route::post('/{id}/tolak', [KurasiController::class, 'tolak'])->name('tolak');
    });

    // ── PENETAPAN HARGA (Pimpinan) ────────────────────────────────────────────
    Route::middleware('role:pimpinan')->prefix('harga')->name('harga.')->group(function () {
        Route::get('/{id}/tetapkan', [HargaController::class, 'form'])->name('form');
        Route::post('/{id}/tetapkan', [HargaController::class, 'tetapkan'])->name('tetapkan');
    });

    // ── KELOLA RTPU ───────────────────────────────────────────────────────────
    Route::middleware('role:rtpu')->prefix('rtpu')->name('rtpu.')->group(function () {
        Route::post('/verifikasi/{id}/setujui', [RtpuController::class, 'setujuiAkun'])->name('verifikasi.setujui');
        Route::post('/verifikasi/{id}/tolak', [RtpuController::class, 'tolakAkun'])->name('verifikasi.tolak');
        Route::get('/publikasi/{id}', [RtpuController::class, 'formPublikasi'])->name('publikasi.form');
        Route::post('/publikasi/{id}', [RtpuController::class, 'publikasi'])->name('publikasi.simpan');
        Route::get('/jadwal/{detailId}/form', [RtpuController::class, 'formJadwal'])->name('jadwal.form');
        Route::post('/jadwal/{detailId}', [RtpuController::class, 'simpanJadwal'])->name('jadwal.simpan');
        Route::post('/jadwal/{jadwalId}/selesai', [RtpuController::class, 'selesaiJadwal'])->name('jadwal.selesai');
    });

    // ── MARKETPLACE (Eksternal) ───────────────────────────────────────────────
    Route::middleware('role:eksternal')->prefix('marketplace')->name('marketplace.')->group(function () {
        Route::get('/', [MarketplaceController::class, 'index'])->name('index');
        Route::get('/{id}', [MarketplaceController::class, 'show'])->name('show');
    });
});


