<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Inovasi;
use App\Models\MediaInovasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * InovasiController
 * Digunakan oleh Admin Jurusan / P3M untuk mengajukan, mengedit, dan menghapus inovasi atas nama Dosen/Mahasiswa.
 */
class InovasiController extends Controller
{
    // ── Form Ajukan Inovasi ───────────────────────────────────────────────────
    public function create()
    {
        $pengajuList = User::whereIn('role', ['dosen', 'mahasiswa'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('inovasi.create', compact('pengajuList'));
    }

    // ── Form Ajukan Inovasi (Tampilan P3M / Admin Jurusan) ───────────────────
    public function p3mAjukan()
    {
        $pengajuList = User::whereIn('role', ['dosen', 'mahasiswa'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('dashboard.p3m-ajukan', compact('pengajuList'));
    }

    // ── Simpan Pengajuan Baru ─────────────────────────────────────────────────
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pengaju_id'            => [
                'required',
                'uuid',
                Rule::exists('users', 'id')->whereIn('role', ['dosen', 'mahasiswa']),
            ],
            'judul'                 => 'required|string|max:500',
            'deskripsi'             => 'required|string',
            'tipe_item'             => 'required|in:produk_fisik,jasa',
            'url_dokumen_pendukung' => 'nullable|url|max:2000',
            'url_foto_prototipe'    => 'nullable|url|max:2000',
            'url_video_youtube'     => 'nullable|url|max:2000',
            'stok'                  => 'nullable|integer|min:0',
            'status_ketersediaan'   => 'nullable|in:tersedia,pre_order',
            'estimasi_preorder'     => 'nullable|string|max:100',
            'satuan'                => 'nullable|string|max:50',
        ], [
            'pengaju_id.required' => 'Pemilik/Pengaju inovasi (Dosen/Mahasiswa) wajib dipilih.',
            'pengaju_id.exists'   => 'Pengaju yang dipilih harus berstatus Dosen atau Mahasiswa.',
            'judul.required'      => 'Judul inovasi wajib diisi.',
            'deskripsi.required'  => 'Deskripsi inovasi wajib diisi.',
            'tipe_item.required'  => 'Tipe item wajib dipilih.',
            'tipe_item.in'        => 'Tipe item tidak valid.',
        ]);

        $slug = Str::slug($validated['judul']) . '-' . Str::random(6);
        $pengaju = User::findOrFail($validated['pengaju_id']);
        $isProduk = $validated['tipe_item'] === 'produk_fisik';
        $statusKetersediaan = $isProduk ? ($validated['status_ketersediaan'] ?? 'tersedia') : 'tersedia';
        $stok = $isProduk ? ($statusKetersediaan === 'pre_order' ? ($validated['stok'] ?? 0) : ($validated['stok'] ?? 0)) : null;

        $inovasi = Inovasi::create([
            'pengaju_id'            => $pengaju->id,
            'judul'                 => $validated['judul'],
            'slug'                  => $slug,
            'deskripsi'             => $validated['deskripsi'],
            'tipe_item'             => $validated['tipe_item'],
            'url_dokumen_pendukung' => $validated['url_dokumen_pendukung'] ?? null,
            'url_foto_prototipe'    => $validated['url_foto_prototipe'] ?? null,
            'stok'                  => $stok,
            'status_ketersediaan'   => $statusKetersediaan,
            'estimasi_preorder'     => $isProduk ? ($validated['estimasi_preorder'] ?? null) : null,
            'satuan'                => $validated['satuan'] ?? ($validated['tipe_item'] === 'jasa' ? 'sesi' : 'pcs'),
            'status_kurasi'         => 'menunggu_validasi',
            'is_published'          => false,
        ]);

        // Simpan video YouTube ke tabel media_inovasi (tanpa migrasi baru)
        if (! empty($validated['url_video_youtube'])) {
            MediaInovasi::create([
                'inovasi_id' => $inovasi->id,
                'url_media'  => $validated['url_video_youtube'],
                'tipe_media' => 'video',
                'keterangan' => 'Video Demo YouTube',
                'urutan'     => 1,
            ]);
        }

        $actorLabel = Auth::user()->role === 'rtpu' ? 'RTPU' : 'Admin Jurusan/P3M';

        // Catat ke audit log
        AuditLog::create([
            'user_id'    => Auth::id(),
            'user_name'  => Auth::user()->name,
            'user_role'  => Auth::user()->role,
            'aksi'       => 'INSERT',
            'nama_tabel' => 'inovasi',
            'record_id'  => $inovasi->id,
            'nilai_baru' => [
                'judul'      => $inovasi->judul,
                'tipe_item'  => $inovasi->tipe_item,
                'pengaju_id' => $pengaju->id,
            ],
            'deskripsi'  => $actorLabel . ' menginput inovasi baru: ' . $inovasi->judul . ' (Pemilik: ' . $pengaju->name . ')',
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Inovasi "' . $inovasi->judul . '" atas nama ' . $pengaju->name . ' berhasil ditambahkan dan masuk antrian validasi P3M.');
    }

    // ── Detail Inovasi ────────────────────────────────────────────────────────
    public function show(string $id)
    {
        $inovasi = Inovasi::with(['pengaju', 'kurator', 'penetapHarga', 'publisher', 'media'])->findOrFail($id);

        // Admin Jurusan / P3M dan RTPU bisa edit saat status menunggu/revisi
        $bisaEdit = in_array(Auth::user()->role, ['p3m', 'rtpu'], true)
            && in_array($inovasi->status_kurasi, ['menunggu_validasi', 'revisi']);

        return view('inovasi.show', compact('inovasi', 'bisaEdit'));
    }

    // ── Form Edit Inovasi ─────────────────────────────────────────────────────
    public function edit(string $id)
    {
        $inovasi = Inovasi::findOrFail($id);

        // Hanya bisa edit jika masih dalam status menunggu atau revisi
        if (!in_array($inovasi->status_kurasi, ['menunggu_validasi', 'revisi'])) {
            return redirect()->route('inovasi.show', $id)
                ->with('error', 'Inovasi tidak dapat diedit karena sudah dikurasi.');
        }

        $pengajuList = User::whereIn('role', ['dosen', 'mahasiswa'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('inovasi.edit', compact('inovasi', 'pengajuList'));
    }

    // ── Update Inovasi ────────────────────────────────────────────────────────
    public function update(Request $request, string $id)
    {
        $inovasi = Inovasi::findOrFail($id);

        if (!in_array($inovasi->status_kurasi, ['menunggu_validasi', 'revisi'])) {
            return redirect()->route('inovasi.show', $id)
                ->with('error', 'Inovasi tidak dapat diedit.');
        }

        $validated = $request->validate([
            'pengaju_id'            => [
                'required',
                'uuid',
                Rule::exists('users', 'id')->whereIn('role', ['dosen', 'mahasiswa']),
            ],
            'judul'                 => 'required|string|max:500',
            'deskripsi'             => 'required|string',
            'url_dokumen_pendukung' => 'nullable|url|max:2000',
            'url_foto_prototipe'    => 'nullable|url|max:2000',
            'url_video_youtube'     => 'nullable|url|max:2000',
            'stok'                  => 'nullable|integer|min:0',
            'status_ketersediaan'   => 'nullable|in:tersedia,pre_order',
            'estimasi_preorder'     => 'nullable|string|max:100',
            'satuan'                => 'nullable|string|max:50',
        ]);

        $nilaiLama = $inovasi->only(['pengaju_id', 'judul', 'deskripsi', 'status_kurasi', 'status_ketersediaan']);
        $isProduk = $inovasi->tipe_item === 'produk_fisik';

        $inovasi->update([
            'pengaju_id'            => $validated['pengaju_id'],
            'judul'                 => $validated['judul'],
            'deskripsi'             => $validated['deskripsi'],
            'url_dokumen_pendukung' => $validated['url_dokumen_pendukung'] ?? null,
            'url_foto_prototipe'    => $validated['url_foto_prototipe'] ?? null,
            'stok'                  => $isProduk ? ($validated['stok'] ?? 0) : null,
            'status_ketersediaan'   => $isProduk ? ($validated['status_ketersediaan'] ?? $inovasi->status_ketersediaan) : 'tersedia',
            'estimasi_preorder'     => $isProduk ? ($validated['estimasi_preorder'] ?? null) : null,
            'satuan'                => $validated['satuan'] ?? $inovasi->satuan,
            // Jika sedang revisi, kembali ke menunggu_validasi setelah diedit
            'status_kurasi'         => $inovasi->status_kurasi === 'revisi' ? 'menunggu_validasi' : $inovasi->status_kurasi,
        ]);

        // Sinkronisasi video YouTube pada media_inovasi
        if (! empty($validated['url_video_youtube'])) {
            MediaInovasi::updateOrCreate(
                ['inovasi_id' => $inovasi->id, 'tipe_media' => 'video'],
                [
                    'url_media'  => $validated['url_video_youtube'],
                    'keterangan' => 'Video Demo YouTube',
                    'urutan'     => 1,
                ]
            );
        } elseif ($request->has('url_video_youtube')) {
            MediaInovasi::where('inovasi_id', $inovasi->id)->where('tipe_media', 'video')->delete();
        }

        $actorLabel = Auth::user()->role === 'rtpu' ? 'RTPU' : 'Admin Jurusan/P3M';

        AuditLog::create([
            'user_id'    => Auth::id(),
            'user_name'  => Auth::user()->name,
            'user_role'  => Auth::user()->role,
            'aksi'       => 'UPDATE',
            'nama_tabel' => 'inovasi',
            'record_id'  => $inovasi->id,
            'nilai_lama' => $nilaiLama,
            'nilai_baru' => $inovasi->only(['pengaju_id', 'judul', 'deskripsi', 'status_kurasi']),
            'deskripsi'  => $actorLabel . ' memperbarui inovasi: ' . $inovasi->judul,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Inovasi berhasil diperbarui dan dikirim ulang untuk validasi P3M.');
    }

    // ── Hapus Inovasi ─────────────────────────────────────────────────────────
    public function destroy(string $id)
    {
        $inovasi = Inovasi::findOrFail($id);

        if (!in_array($inovasi->status_kurasi, ['menunggu_validasi', 'revisi'])) {
            return redirect()->route('dashboard')
                ->with('error', 'Inovasi tidak dapat dihapus karena sudah dikurasi.');
        }

        $judul = $inovasi->judul;
        $inovasi->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Inovasi "' . $judul . '" berhasil dihapus.');
    }
}

