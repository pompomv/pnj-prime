<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pengaturan Hak Akses (Role & Permissions) - Super Admin PNJ Prime</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBF0E6; color: #1E293B; }</style>
</head>
<body class="min-h-screen flex bg-[#FBF0E6] text-slate-800 antialiased">
  <aside class="w-64 bg-[#F9EFE6] border-r border-[#EAD9CA] flex flex-col justify-between shrink-0 sticky top-0 h-screen">
    <div class="p-5 space-y-6">
      <a href="{{ url('/beranda') }}" class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-[#04786B] text-white font-extrabold text-sm flex items-center justify-center">P</div>
        <div><div class="text-sm font-extrabold text-slate-900 leading-none">PNJ Prime</div><div class="text-[8px] font-extrabold uppercase text-slate-400 mt-1">Super Admin / Sentra Bisnis PNJ</div></div>
      </a>
      <nav class="space-y-1 text-xs font-semibold">
        <a href="{{ url('/preview-dashboard/pimpinan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="layout-grid" class="w-4 h-4 text-slate-400"></i><span>Overview / Ringkasan Dasbor</span></a>
        <div class="px-3.5 py-2 text-slate-900 font-extrabold">Manajemen Pengguna</div>
        <a href="{{ url('/preview-dashboard/superadmin/roles') }}" class="block ml-4 px-3.5 py-2 rounded-xl bg-[#EFE2D4] text-[#04786B] font-extrabold">Pengaturan Hak Akses</a>
        <a href="{{ url('/preview-dashboard/pengaju') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="badge-check" class="w-4 h-4 text-slate-400"></i><span>Manajemen Inovasi &amp; Kurasi</span></a>
        <a href="{{ url('/preview-dashboard/rtpu') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="store" class="w-4 h-4 text-slate-400"></i><span>Inventaris &amp; Etalase Produk</span></a>
        <a href="{{ url('/preview-dashboard/rtpu/kyc') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="shield-check" class="w-4 h-4 text-slate-400"></i><span>Verifikasi KYC</span></a>
        <a href="{{ url('/preview-dashboard/pimpinan/transaksi') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="landmark" class="w-4 h-4 text-slate-400"></i><span>Keuangan &amp; BLU</span></a>
      </nav>
    </div>
    <div class="p-4"><div class="p-3 rounded-2xl bg-[#EFE2D4] text-xs font-extrabold">Bambang Wicaksono, M.K<div class="text-[9px] font-normal text-slate-500">Super Admin Sistem PNJ</div></div></div>
  </aside>
  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-[#FBF0E6]/95 border-b border-[#EAD9CA] px-8 flex items-center justify-between sticky top-0 z-30">
      <div class="text-xs text-slate-500">Sentra Bisnis PNJ &gt; Manajemen Pengguna &gt; <span class="text-[#04786B] font-bold">Pengaturan Hak Akses</span></div>
      <span class="px-3 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">✓ SK Direktur BLU Aktif</span>
    </header>
    <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">
      <div>
        <span class="px-2.5 py-1 rounded-lg bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">SK Rektor / Direktur BLU No. 18/PNJ/2024</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">Pengaturan Akses Halaman (Role &amp; Permissions)</h1>
        <p class="text-xs text-slate-600 mt-1">Kelola otorisasi granular dan hak akses visibilitas halaman bagi seluruh entitas internal ekosistem PNJ Prime Politeknik Negeri Jakarta.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6]"><div class="text-[10px] font-extrabold uppercase text-slate-400">Total Peran Internal</div><div class="text-2xl font-extrabold mt-2">4 Role Aktif</div><div class="text-[11px] text-slate-500 mt-1">Peneliti, P3M, Pimpinan, Admin RTPU</div></div>
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6]"><div class="text-[10px] font-extrabold uppercase text-slate-400">Modul Terkelola</div><div class="text-2xl font-extrabold mt-2">6 Modul Utama</div><div class="text-[11px] text-slate-500 mt-1">Hilirisasi &amp; BLU Terintegrasi</div></div>
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6]"><div class="text-[10px] font-extrabold uppercase text-slate-400">Kebijakan Keamanan</div><div class="text-2xl font-extrabold mt-2">Terkoneksi SSO PNJ</div><div class="text-[11px] text-slate-500 mt-1">2FA Mandatory &amp; Sesi Aktif 30 Menit</div></div>
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6]"><div class="text-[10px] font-extrabold uppercase text-slate-400">Status Konfigurasi</div><div class="text-2xl font-extrabold mt-2">Tersimpan Penuh</div><div class="text-[11px] text-slate-500 mt-1">Hari ini, 09:40 WIB oleh Bambang W.</div></div>
      </div>
      <section class="bg-white rounded-3xl border border-[#F0E2D6] overflow-hidden">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-[#FCF3EB] border-b border-[#EFE0D3] text-[10px] font-extrabold uppercase">
              <th class="py-4 px-6 text-[#04786B]">Modul &amp; Halaman Sistem (6 Modul)</th>
              <th class="py-4 px-4 text-center">P3M / Admin Jurusan</th>
              <th class="py-4 px-4 text-center">Pimpinan</th>
              <th class="py-4 px-6 text-center bg-[#F3E7DA]">Admin RTPU <span class="px-1.5 py-0.5 rounded bg-[#04786B] text-white text-[8px]">Super Admin</span></th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach ([
              ['nama'=>'Modul Pengajuan Inovasi','tag'=>'Portal Peneliti','desc'=>'Pengisian proposal, unggah berkas prototipe TRL, formulir HPP komponen riset.','p3m'=>true,'pimp'=>false,'rtpu'=>true],
              ['nama'=>'Dasbor Kurasi & Evaluasi','tag'=>'Kurasi & Validasi','desc'=>'Penilaian 4 pilar kelayakan, telaah berkas reviewer LPPM, penentuan kelolosan sidang.','p3m'=>true,'pimp'=>true,'rtpu'=>true],
              ['nama'=>'Dasbor Penetapan HPP','tag'=>'Finansial & Tarif','desc'=>'Perhitungan tarif resmi layanan BLU, margin keberlanjutan lab, SK Direktur tarif komersial.','p3m'=>false,'pimp'=>true,'rtpu'=>false],
              ['nama'=>'Verifikasi KYC Eksternal','tag'=>'Tata Kelola Pengguna','desc'=>'Validasi dokumen KTP, NPWP, perizinan institusi, dan penerbitan akun resmi mitra.','p3m'=>false,'pimp'=>false,'rtpu'=>true],
              ['nama'=>'Manajemen Etalase','tag'=>'Komersialisasi Riset','desc'=>'Penerbitan produk terkurasi, manajemen stok inventaris, penyesuaian katalog publik.','p3m'=>false,'pimp'=>false,'rtpu'=>true],
              ['nama'=>'Laporan Transaksi BLU','tag'=>'Akuntansi & Audit','desc'=>'Rekapitulasi omzet komersial, royalti invensi, integrasi rekening penerimaan negara.','p3m'=>false,'pimp'=>true,'rtpu'=>false],
            ] as $m)
            <tr>
              <td class="py-4 px-6 max-w-md"><div class="font-extrabold text-slate-900 text-sm">{{ $m['nama'] }} <span class="px-2 py-0.5 rounded bg-[#FCF3EB] text-[9px]">{{ $m['tag'] }}</span></div><p class="text-[11px] text-slate-500 mt-1">{{ $m['desc'] }}</p></td>
              @foreach (['p3m','pimp','rtpu'] as $col)
              <td class="py-4 px-4 text-center {{ $col==='rtpu' ? 'bg-[#F9EFE6]/60' : '' }}">
                <button type="button" onclick="togglePerm(this)" data-active="{{ $m[$col] ? '1' : '0' }}" class="inline-flex flex-col items-center gap-1">
                  <span class="w-11 h-6 rounded-full p-0.5 transition flex items-center {{ $m[$col] ? 'bg-[#04786B] justify-end' : 'bg-[#EAD9CA] justify-start' }}"><span class="w-5 h-5 rounded-full bg-white"></span></span>
                  <span class="perm-label text-[9px] font-extrabold {{ $m[$col] ? 'text-[#04786B]' : 'text-slate-400' }}">{{ $m[$col] ? 'Aktif' : 'Non-aktif' }}</span>
                </button>
              </td>
              @endforeach
            </tr>
            @endforeach
          </tbody>
        </table>
      </section>
      <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] flex flex-wrap items-center justify-between gap-4">
        <span class="text-xs text-slate-600">Setiap modifikasi hak akses akan dicatat dalam <strong>Audit Log Sistem</strong>.</span>
        <div class="flex gap-2.5 text-xs">
          <button type="button" onclick="window.location.reload()" class="px-4 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] font-bold">Batalkan Perubahan</button>
          <button type="button" onclick="alert('Matriks Role & Permissions berhasil disimpan!')" class="px-5 py-2.5 rounded-xl bg-[#04786B] text-white font-extrabold">💾 Simpan Perubahan Akses</button>
        </div>
      </div>
    </main>
  </div>
  <script>
    lucide.createIcons();
    function togglePerm(btn){
      const next = btn.dataset.active !== '1';
      btn.dataset.active = next ? '1' : '0';
      const track = btn.querySelector('span');
      const label = btn.querySelector('.perm-label');
      track.className = 'w-11 h-6 rounded-full p-0.5 transition flex items-center ' + (next ? 'bg-[#04786B] justify-end' : 'bg-[#EAD9CA] justify-start');
      label.className = 'perm-label text-[9px] font-extrabold ' + (next ? 'text-[#04786B]' : 'text-slate-400');
      label.textContent = next ? 'Aktif' : 'Non-aktif';
    }
  </script>
</body>
</html>
