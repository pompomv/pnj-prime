<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\DetailTransaksi;
use App\Models\Inovasi;
use App\Models\MediaInovasi;
use App\Models\PenjadwalanJasa;
use App\Models\Transaksi;
use App\Models\User;
use App\Support\RolePermissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * RtpuController
 * Digunakan oleh RTPU untuk verifikasi akun eksternal, kelola publikasi etalase, dan penjadwalan jasa.
 */
class RtpuController extends Controller
{
    // ── Detail Akun Eksternal ──────────────────────────────────────────────────
    public function detailAkun(string $id)
    {
        $akun = User::where('role', 'eksternal')
            ->with('verifikator')
            ->findOrFail($id);

        return view('rtpu.akun_detail', compact('akun'));
    }

    // ── Verifikasi Akun Eksternal: Setujui ─────────────────────────────────────
    public function setujuiAkun(string $id)
    {
        $user = User::where('role', 'eksternal')->findOrFail($id);
        $statusLama = $user->status_verifikasi;

        $user->update([
            'status_verifikasi'  => 'disetujui',
            'is_active'          => true,
            'diverifikasi_oleh'  => Auth::id(),
            'diverifikasi_pada'  => now(),
            'catatan_verifikasi' => null,
        ]);

        AuditLog::create([
            'user_id'    => Auth::id(),
            'user_name'  => Auth::user()->name,
            'user_role'  => 'rtpu',
            'aksi'       => 'VERIFIKASI_AKUN',
            'nama_tabel' => 'users',
            'record_id'  => $user->id,
            'nilai_lama' => ['status_verifikasi' => $statusLama],
            'nilai_baru' => ['status_verifikasi' => 'disetujui', 'is_active' => true],
            'deskripsi'  => 'RTPU menyetujui akun eksternal: ' . $user->name . ' (' . $user->email . ')',
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('rtpu.kyc')
            ->with('success', 'Akun eksternal "' . $user->name . '" telah disetujui dan diaktifkan.');
    }

    // ── Verifikasi Akun Eksternal: Tolak ───────────────────────────────────────
    public function tolakAkun(Request $request, string $id)
    {
        $request->validate([
            'catatan_verifikasi' => 'required|string|min:5|max:1000',
        ], [
            'catatan_verifikasi.required' => 'Alasan penolakan akun wajib diisi.',
            'catatan_verifikasi.min'      => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $user = User::where('role', 'eksternal')->findOrFail($id);
        $statusLama = $user->status_verifikasi;

        $user->update([
            'status_verifikasi'  => 'ditolak',
            'is_active'          => false,
            'diverifikasi_oleh'  => Auth::id(),
            'diverifikasi_pada'  => now(),
            'catatan_verifikasi' => $request->catatan_verifikasi,
        ]);

        AuditLog::create([
            'user_id'    => Auth::id(),
            'user_name'  => Auth::user()->name,
            'user_role'  => 'rtpu',
            'aksi'       => 'VERIFIKASI_AKUN',
            'nama_tabel' => 'users',
            'record_id'  => $user->id,
            'nilai_lama' => ['status_verifikasi' => $statusLama],
            'nilai_baru' => [
                'status_verifikasi'  => 'ditolak',
                'is_active'          => false,
                'catatan_verifikasi' => $request->catatan_verifikasi
            ],
            'deskripsi'  => 'RTPU menolak akun eksternal: ' . $user->name . '. Alasan: ' . $request->catatan_verifikasi,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('rtpu.kyc')
            ->with('success', 'Akun eksternal "' . $user->name . '" telah ditolak.');
    }

    // ── Form Publikasi Inovasi ke Etalase ─────────────────────────────────────
    public function formPublikasi(string $id)
    {
        $inovasi = Inovasi::with(['pengaju', 'kurator', 'penetapHarga'])->findOrFail($id);

        if ($inovasi->status_kurasi !== 'lolos_p3m' || empty($inovasi->harga_jual)) {
            return redirect()->route('dashboard')
                ->with('error', 'Inovasi harus lolos kurasi P3M dan telah ditetapkan harganya oleh Pimpinan.');
        }

        return view('rtpu.publikasi', compact('inovasi'));
    }

    // ── Simpan Status Publikasi ───────────────────────────────────────────────
    public function publikasi(Request $request, string $id)
    {
        $inovasi = Inovasi::findOrFail($id);

        if ($inovasi->status_kurasi !== 'lolos_p3m' || empty($inovasi->harga_jual)) {
            return redirect()->route('dashboard')
                ->with('error', 'Inovasi belum memenuhi syarat publikasi.');
        }

        $validated = $request->validate([
            'is_published'        => 'required|boolean',
            'judul'               => 'nullable|string|max:255',
            'deskripsi_promosi'   => 'nullable|string',
            'status_ketersediaan' => 'nullable|in:tersedia,pre_order',
            'estimasi_preorder'   => 'nullable|string|max:100',
            'stok'                => 'nullable|integer|min:0',
            'foto_prototipe'      => 'nullable|image|max:4096',
            'url_video_youtube'   => 'nullable|url|max:500',
        ]);

        $isPublished = $request->boolean('is_published');
        $aksi = $isPublished ? 'PUBLISH' : 'UNPUBLISH';
        $lama = [
            'is_published'      => $inovasi->is_published,
            'deskripsi_promosi' => $inovasi->deskripsi_promosi,
        ];

        $fotoUrl = $inovasi->url_foto_prototipe;
        if ($request->hasFile('foto_prototipe')) {
            $path = $request->file('foto_prototipe')->store('inovasi/foto', 'public');
            $fotoUrl = asset('storage/' . $path);
        }

        $inovasi->update([
            'judul'               => $validated['judul'] ?? $inovasi->judul,
            'is_published'        => $isPublished,
            'deskripsi_promosi'   => $validated['deskripsi_promosi'] ?? $inovasi->deskripsi_promosi,
            'status_ketersediaan' => $validated['status_ketersediaan'] ?? $inovasi->status_ketersediaan,
            'estimasi_preorder'   => $validated['estimasi_preorder'] ?? $inovasi->estimasi_preorder,
            'stok'                => $inovasi->tipe_item === 'produk_fisik' && array_key_exists('stok', $validated) && $validated['stok'] !== null
                ? (int) $validated['stok']
                : $inovasi->stok,
            'url_foto_prototipe'  => $fotoUrl,
            'dipublikasi_oleh'    => Auth::id(),
            'dipublikasi_pada'    => $isPublished ? now() : $inovasi->dipublikasi_pada,
        ]);

        if (array_key_exists('url_video_youtube', $validated)) {
            $ytUrl = trim((string) ($validated['url_video_youtube'] ?? ''));
            if ($ytUrl !== '') {
                MediaInovasi::updateOrCreate(
                    ['inovasi_id' => $inovasi->id, 'tipe_media' => 'video'],
                    ['url_media' => $ytUrl, 'judul_media' => 'Video Demo Produk (YouTube)', 'urutan' => 1]
                );
            } else {
                MediaInovasi::where('inovasi_id', $inovasi->id)->where('tipe_media', 'video')->delete();
            }
        }

        AuditLog::create([
            'user_id'    => Auth::id(),
            'user_name'  => Auth::user()->name,
            'user_role'  => 'rtpu',
            'aksi'       => $aksi,
            'nama_tabel' => 'inovasi',
            'record_id'  => $inovasi->id,
            'nilai_lama' => $lama,
            'nilai_baru' => [
                'is_published'      => $isPublished,
                'deskripsi_promosi' => $validated['deskripsi_promosi'] ?? null,
            ],
            'deskripsi'  => 'RTPU mengubah status publikasi inovasi: ' . $inovasi->judul . ' menjadi ' . ($isPublished ? 'PUBLIK (Aktif di Etalase)' : 'DRAFT / DIHAPUS DARI ETALASE'),
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('rtpu.publikasi.index', ['inovasi_id' => $inovasi->id])
            ->with('success', 'Detail & status publikasi "' . $inovasi->judul . '" berhasil disimpan.');
    }

    // ── Form Penjadwalan Jasa ─────────────────────────────────────────────────
    public function formJadwal(string $detailId)
    {
        $detail = DetailTransaksi::with(['inovasi', 'transaksi.pembeli', 'jadwal'])->findOrFail($detailId);

        return view('rtpu.jadwal_form', compact('detail'));
    }

    // ── Simpan Jadwal Jasa ───────────────────────────────────────────────────
    public function simpanJadwal(Request $request, string $detailId)
    {
        $detail = DetailTransaksi::findOrFail($detailId);

        $validated = $request->validate([
            'waktu_mulai'       => 'required|date|after_or_equal:today',
            'waktu_selesai'     => 'required|date|after:waktu_mulai',
            'lokasi'            => 'required|string|max:255',
            'keterangan_jadwal' => 'nullable|string',
        ], [
            'waktu_mulai.required'       => 'Waktu mulai pelaksanaan wajib diisi.',
            'waktu_mulai.after_or_equal' => 'Waktu mulai tidak boleh di tanggal yang sudah lewat.',
            'waktu_selesai.required'     => 'Waktu selesai wajib diisi.',
            'waktu_selesai.after'        => 'Waktu selesai harus setelah waktu mulai.',
            'lokasi.required'            => 'Lokasi ruangan/laboratorium wajib diisi.',
        ]);

        $jadwal = PenjadwalanJasa::updateOrCreate(
            ['detail_transaksi_id' => $detail->id],
            [
                'waktu_mulai'       => $validated['waktu_mulai'],
                'waktu_selesai'     => $validated['waktu_selesai'],
                'lokasi'            => $validated['lokasi'],
                'keterangan_jadwal' => $validated['keterangan_jadwal'] ?? null,
                'status_jadwal'     => 'terjadwal',
                'dijadwalkan_oleh'  => Auth::id(),
                'dijadwalkan_pada'  => now(),
            ]
        );

        AuditLog::create([
            'user_id'    => Auth::id(),
            'user_name'  => Auth::user()->name,
            'user_role'  => 'rtpu',
            'aksi'       => 'UPDATE',
            'nama_tabel' => 'penjadwalan_jasa',
            'record_id'  => $jadwal->id,
            'nilai_baru' => $jadwal->only(['status_jadwal', 'waktu_mulai', 'waktu_selesai', 'lokasi']),
            'deskripsi'  => 'RTPU menjadwalkan jasa: ' . $detail->judul_saat_transaksi . ' di ' . $validated['lokasi'],
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Jadwal pelaksanaan jasa telah berhasil ditetapkan.');
    }

    // ── Tandai Jasa Selesai & Upload Bukti ─────────────────────────────────────
    public function selesaiJadwal(Request $request, string $jadwalId)
    {
        $jadwal = PenjadwalanJasa::findOrFail($jadwalId);

        $validated = $request->validate([
            'url_bukti_pelaksanaan' => 'required|url|max:2000',
            'catatan_pelaksanaan'   => 'nullable|string',
        ], [
            'url_bukti_pelaksanaan.required' => 'URL bukti pelaksanaan (foto/dokumen) wajib disertakan.',
            'url_bukti_pelaksanaan.url'      => 'URL bukti pelaksanaan harus berformat URL yang valid.',
        ]);

        $jadwal->update([
            'status_jadwal'         => 'selesai',
            'url_bukti_pelaksanaan' => $validated['url_bukti_pelaksanaan'],
            'catatan_pelaksanaan'   => $validated['catatan_pelaksanaan'] ?? null,
        ]);

        AuditLog::create([
            'user_id'    => Auth::id(),
            'user_name'  => Auth::user()->name,
            'user_role'  => 'rtpu',
            'aksi'       => 'UPDATE',
            'nama_tabel' => 'penjadwalan_jasa',
            'record_id'  => $jadwal->id,
            'nilai_baru' => ['status_jadwal' => 'selesai'],
            'deskripsi'  => 'RTPU menandai pelaksanaan jasa selesai dengan bukti: ' . $validated['url_bukti_pelaksanaan'],
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Jasa telah ditandai selesai dilaksanakan.');
    }

    // ── Halaman Antrean Verifikasi KYC ───────────────────────────────────────
    public function kyc(Request $request)
    {
        $status = $request->get('status', 'menunggu');
        if (! in_array($status, ['menunggu', 'disetujui', 'ditolak', 'semua'], true)) {
            $status = 'menunggu';
        }
        $search = trim((string) $request->get('q', ''));

        $base = User::where('role', 'eksternal');

        $akunList = (clone $base)
            ->when($status !== 'semua', fn ($q) => $q->where('status_verifikasi', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'ILIKE', "%{$search}%")
                       ->orWhere('nama_lengkap', 'ILIKE', "%{$search}%")
                       ->orWhere('email', 'ILIKE', "%{$search}%")
                       ->orWhere('nama_perusahaan', 'ILIKE', "%{$search}%")
                       ->orWhere('nik', 'ILIKE', "%{$search}%")
                       ->orWhere('nib', 'ILIKE', "%{$search}%");
                });
            })
            ->with('verifikator')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'menunggu'  => (clone $base)->where('status_verifikasi', 'menunggu')->count(),
            'disetujui' => (clone $base)->where('status_verifikasi', 'disetujui')->count(),
            'ditolak'   => (clone $base)->where('status_verifikasi', 'ditolak')->count(),
            'semua'     => (clone $base)->count(),
        ];

        return view('dashboard.rtpu-kyc', compact('akunList', 'stats', 'status', 'search'));
    }

    // ── Halaman Review / Kurasi Usulan Inovasi (Admin RTPU) ─────────────────
    public function kurasiIndex(Request $request)
    {
        $status = $request->get('status', 'menunggu');
        if (! in_array($status, ['menunggu', 'revisi', 'lolos_p3m', 'ditolak', 'semua'], true)) {
            $status = 'menunggu';
        }
        $search = trim((string) $request->get('q', ''));

        $base = Inovasi::query();

        $inovasiList = (clone $base)
            ->when($status === 'menunggu', fn ($q) => $q->where('status_kurasi', 'menunggu_validasi'))
            ->when(in_array($status, ['revisi', 'lolos_p3m', 'ditolak'], true), fn ($q) => $q->where('status_kurasi', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('judul', 'ILIKE', "%{$search}%")
                       ->orWhereHas('pengaju', fn ($qu) => $qu->where('name', 'ILIKE', "%{$search}%"));
                });
            })
            ->with(['pengaju', 'kurator'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'menunggu'  => (clone $base)->where('status_kurasi', 'menunggu_validasi')->count(),
            'revisi'    => (clone $base)->where('status_kurasi', 'revisi')->count(),
            'lolos_p3m' => (clone $base)->where('status_kurasi', 'lolos_p3m')->count(),
            'ditolak'   => (clone $base)->where('status_kurasi', 'ditolak')->count(),
            'semua'     => (clone $base)->count(),
        ];

        return view('rtpu.kurasi', compact('inovasiList', 'stats', 'status', 'search'));
    }

    // ── Halaman Tambah Produk dari Hasil Kurasi ──────────────────────────────
    public function tambahProduk()
    {
        $siapPublikasi = Inovasi::where('status_kurasi', 'lolos_p3m')
            ->whereNotNull('harga_jual')
            ->where('is_published', false)
            ->with(['pengaju', 'kurator', 'penetapHarga'])
            ->latest()
            ->get();

        return view('dashboard.rtpu-tambah-produk', compact('siapPublikasi'));
    }

    // ── Halaman Publikasi Produk ──────────────────────────────────────────────
    public function publikasiList(Request $request, ?string $id = null)
    {
        $kandidatPublikasi = Inovasi::where('status_kurasi', 'lolos_p3m')
            ->whereNotNull('harga_jual')
            ->with(['pengaju', 'kurator', 'penetapHarga', 'media'])
            ->orderBy('is_published', 'asc')
            ->latest()
            ->get();

        $selectedId = $id ?: $request->query('inovasi_id');
        $inovasi = $selectedId
            ? $kandidatPublikasi->firstWhere('id', $selectedId)
                ?? Inovasi::with(['pengaju', 'kurator', 'penetapHarga', 'media'])->findOrFail($selectedId)
            : $kandidatPublikasi->first();

        return view('dashboard.rtpu-publikasi', compact('inovasi', 'kandidatPublikasi'));
    }

    // ── Manajemen & Detail Pesanan (Admin RTPU) ──────────────────────────────
    public function pesananIndex(Request $request)
    {
        $status = $request->get('status', 'semua');
        $search = trim((string) $request->get('q', ''));

        $query = Transaksi::with(['pembeli', 'rekeningBlu', 'items.jadwal'])
            ->when($status === 'menunggu_verifikasi', fn ($q) => $q->where('status_pembayaran', 'menunggu_pembayaran')->whereNotNull('url_bukti_pembayaran'))
            ->when($status === 'menunggu_pembayaran', fn ($q) => $q->where('status_pembayaran', 'menunggu_pembayaran')->whereNull('url_bukti_pembayaran'))
            ->when($status === 'lunas', fn ($q) => $q->where('status_pembayaran', 'lunas'))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('nomor_order', 'ILIKE', "%{$search}%")
                       ->orWhereHas('pembeli', fn ($qu) => $qu->where('name', 'ILIKE', "%{$search}%")->orWhere('nama_perusahaan', 'ILIKE', "%{$search}%"));
                });
            })
            ->latest();

        $transaksiList = $query->paginate(12)->withQueryString();

        $stats = [
            'total'               => Transaksi::count(),
            'menunggu_verifikasi' => Transaksi::where('status_pembayaran', 'menunggu_pembayaran')->whereNotNull('url_bukti_pembayaran')->count(),
            'menunggu_pembayaran' => Transaksi::where('status_pembayaran', 'menunggu_pembayaran')->whereNull('url_bukti_pembayaran')->count(),
            'lunas'               => Transaksi::where('status_pembayaran', 'lunas')->count(),
        ];

        return view('rtpu.pesanan', compact('transaksiList', 'stats', 'status', 'search'));
    }

    public function pesananShow(string $id)
    {
        $transaksi = Transaksi::with(['pembeli', 'rekeningBlu', 'dikonfirmasiOleh', 'items.inovasi', 'items.jadwal'])
            ->findOrFail($id);

        return view('rtpu.pesanan_detail', compact('transaksi'));
    }

    // ── Konfirmasi Pembayaran BLU ────────────────────────────────────────────
    public function konfirmasiPembayaran(string $id)
    {
        $trx = Transaksi::findOrFail($id);
        $lama = ['status_pembayaran' => $trx->status_pembayaran];

        $trx->update([
            'status_pembayaran' => 'lunas',
            'dikonfirmasi_oleh' => Auth::id(),
            'dikonfirmasi_pada' => now(),
        ]);

        AuditLog::create([
            'user_id'    => Auth::id(),
            'user_name'  => Auth::user()->name,
            'user_role'  => Auth::user()->role,
            'aksi'       => 'APPROVE',
            'nama_tabel' => 'transaksi',
            'record_id'  => $trx->id,
            'nilai_lama' => $lama,
            'nilai_baru' => ['status_pembayaran' => 'lunas'],
            'deskripsi'  => 'RTPU mengkonfirmasi pembayaran lunas untuk order ' . $trx->nomor_order,
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Pembayaran order ' . $trx->nomor_order . ' telah dikonfirmasi LUNAS.');
    }

    // ── Pengaturan Role & Permissions (Superadmin RTPU) ──────────────────────
    public function roles()
    {
        $permissions = RolePermissions::matrix();

        return view('dashboard.superadmin-roles', compact('permissions'));
    }

    public function simpanRoles(Request $request)
    {
        $matrix = RolePermissions::save($request->input('permissions', []));

        AuditLog::create([
            'user_id'    => Auth::id(),
            'user_name'  => Auth::user()->name,
            'user_role'  => Auth::user()->role,
            'aksi'       => 'UPDATE',
            'nama_tabel' => 'role_permissions',
            'record_id'  => null,
            'nilai_baru' => $matrix,
            'deskripsi'  => 'Superadmin RTPU memperbarui matriks Role & Permissions sistem.',
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Matriks Role & Permissions berhasil disimpan dan langsung diberlakukan.');
    }
}

