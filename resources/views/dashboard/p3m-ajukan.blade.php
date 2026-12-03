<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pengajuan Inovasi Baru Jurusan - P3M PNJ Prime</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBF0E6; color: #1E293B; }</style>
</head>
<body class="min-h-screen flex bg-[#FBF0E6] text-slate-800 antialiased">

  <!-- SIDEBAR -->
  <aside class="w-64 bg-[#F9EFE6] border-r border-[#EAD9CA] flex flex-col justify-between shrink-0 sticky top-0 h-screen">
    <div class="p-5 space-y-5">
      <a href="{{ url('/beranda') }}" class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-[#04786B] text-white font-extrabold text-sm flex items-center justify-center">P</div>
        <div><div class="text-sm font-extrabold text-slate-900 leading-none">PNJ Prime</div><div class="text-[8px] font-extrabold uppercase text-[#04786B] mt-1">Sentra Inovasi Vokasi</div></div>
      </a>
      <div class="px-3 py-1.5 rounded-xl bg-[#EFE2D4] text-[10px] font-extrabold text-slate-700">Panel Jurusan Teknik Mesin</div>
      <nav class="space-y-1 text-xs font-semibold">
        <a href="{{ url('/preview-dashboard/pimpinan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="layout-grid" class="w-4 h-4 text-slate-400"></i><span>Ringkasan Dasbor</span></a>
        <a href="{{ url('/preview-dashboard/p3m') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80">
          <span class="flex items-center gap-3"><i data-lucide="folder-check" class="w-4 h-4 text-slate-400"></i><span>Kelola Usulan Jurusan</span></span>
          <span class="px-2 py-0.5 rounded-full bg-[#04786B] text-white text-[10px] font-extrabold">4</span>
        </a>
        <a href="{{ url('/preview-dashboard/p3m/ajukan') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl bg-[#04786B] text-white font-bold shadow-xs"><i data-lucide="plus-circle" class="w-4 h-4"></i><span>Ajukan Inovasi Baru</span></a>
        <a href="{{ url('/preview-dashboard/rtpu') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="book-open" class="w-4 h-4 text-slate-400"></i><span>Katalog Produk Jurusan</span></a>
        <a href="{{ url('/preview-dashboard/pimpinan/transaksi') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="bar-chart-3" class="w-4 h-4 text-slate-400"></i><span>Laporan &amp; Rekapitulasi</span></a>
      </nav>
    </div>
    <div class="p-4">
      <div class="p-3.5 rounded-2xl bg-[#EFE2D4] border border-[#E2D1C0] text-xs">
        <div class="text-[9px] font-extrabold uppercase text-[#04786B]">Status Unit Jurusan</div>
        <div class="font-extrabold text-slate-900 mt-0.5">Jurusan Teknik Mesin</div>
        <div class="text-[10px] text-[#04786B] font-semibold mt-0.5">&bull; 6 Laboratorium Terhubung</div>
      </div>
    </div>
  </aside>

  <!-- MAIN -->
  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-[#FBF0E6]/95 border-b border-[#EAD9CA] px-8 flex items-center justify-between sticky top-0 z-30">
      <div class="text-xs text-slate-500">Beranda Jurusan &gt; Inovasi Jurusan &gt; <span class="text-[#04786B] font-bold">Formulir Ajukan Inovasi Baru</span></div>
      <span class="px-3 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">&bull; TAHUN ANGGARAN 2025 &bull; SIKLUS I</span>
    </header>

    <main class="p-6 lg:p-8 max-w-5xl w-full mx-auto space-y-6">
      <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pengajuan Inovasi Baru Jurusan</h1>
          <p class="text-xs text-slate-600 mt-1">Daftarkan inovasi, prototipe riset terapan, atau paket instrumen laboratorium jurusan ke sentra hilirisasi komersial PNJ Prime untuk verifikasi internal jurusan dan kurasi P3M.</p>
        </div>
        <button type="button" onclick="alert('Draf usulan jurusan disimpan!')" class="px-4 py-2.5 rounded-xl bg-white border border-[#E7D4C5] text-xs font-extrabold text-slate-700">Simpan Draf</button>
      </div>

      <form onsubmit="event.preventDefault(); alert('Usulan inovasi baru jurusan berhasil dikirim ke Verifikasi Jurusan & P3M!'); window.location.href='{{ url('/preview-dashboard/p3m') }}';" class="space-y-6">

        <!-- 1. Data Dasar -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-[#F0E2D6] space-y-4 text-xs">
          <div class="flex items-center justify-between">
            <h2 class="text-base font-extrabold text-slate-900">1. Data Dasar Inovasi &amp; Tim Riset</h2>
            <span class="px-2.5 py-0.5 rounded bg-[#FCF6F0] text-[10px] font-bold text-slate-500">Bagian Terpadu</span>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
              <label class="block font-extrabold mb-1">Judul Inovasi / Nama Produk Hilirisasi *</label>
              <input type="text" value="Mesin CNC Router 3-Axis Presisi Tinggi Terintegrasi IoT Monitoring" class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] font-semibold" />
            </div>
            <div>
              <label class="block font-extrabold mb-1">Unit / Jurusan</label>
              <input type="text" value="Lab Manufaktur Cerdas & Otomasi" class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] font-semibold" />
            </div>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div><label class="block font-extrabold mb-1">NIP Ketua Tim *</label><input type="text" value="19780512200312100" class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] font-mono" /></div>
            <div><label class="block font-extrabold mb-1">Nama Dosen Peneliti Utama *</label><input type="text" value="Ir. Bambang Triyono, M.T." class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] font-semibold" /></div>
            <div><label class="block font-extrabold mb-1">Kategori Produk</label><input type="text" value="Barang/Jasa/Penyewaan" class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] font-semibold" /></div>
          </div>
          <div>
            <label class="block font-extrabold mb-1">Deskripsi Singkat &amp; Nilai Kebaruan Invensi (State of the Art) *</label>
            <textarea rows="3" class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5]">Mesin CNC 3-Axis rancang bangun Lab Manufaktur Cerdas dengan integrasi sensor vibrasi dan thermal berbasis ESP32 Industrial Shield. Dilengkapi modul dashboard pemantauan spindle RPM secara real-time via jaringan lokal institusi/industri mitra guna mencegah patah pahat (tool breakage) prematur pada material paduan aluminium pesawat dan komposit.</textarea>
          </div>
        </div>

        <!-- 3. Skema Ketersediaan & Pemenuhan Pesanan -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-[#F0E2D6] space-y-5 text-xs">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
              <div class="flex items-center gap-2"><h2 class="text-base font-extrabold text-slate-900">3. Skema Ketersediaan &amp; Pemenuhan Pesanan</h2><span class="px-2 py-0.5 rounded bg-[#04786B] text-white text-[9px] font-extrabold">FITUR UTAMA</span></div>
              <p class="text-[11px] text-slate-500">Tentukan model pasokan unit bagi Mitra Industri / Perusahaan maupun pemesan Akun Personal / Umum.</p>
            </div>
            <span class="text-[10px] italic text-slate-400">Dapat disesuaikan sewaktu-waktu sesuai kapasitas lab</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Ready Stock -->
            <div class="p-5 rounded-2xl bg-[#FCF9F6] border border-[#E7D4C5] space-y-3 opacity-80">
              <div class="flex justify-between items-center"><span class="font-extrabold text-slate-700 text-sm">Stok Siap Pakai (Ready Stock)</span><span class="px-2 py-0.5 rounded bg-white border text-[9px] font-bold">Unit Fisik Ada</span></div>
              <p class="text-[11px] text-slate-500">Unit prototipe atau lisensi sistem sudah tersedia secara fisik di laboratorium jurusan dan siap diserahterimakan seketika setelah verifikasi PO/pembayaran tuntas.</p>
              <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-[10px] font-bold mb-1">Unit Siap Kirim</label><input type="text" placeholder="Contoh: 2 Unit" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E7D4C5]" /></div>
                <div><label class="block text-[10px] font-bold mb-1">Estimasi Pengemasan</label><input type="text" placeholder="1-2 Hari Kerja" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E7D4C5]" /></div>
              </div>
              <div><label class="block text-[10px] font-bold mb-1">Lokasi Penyimpanan Rak/Lab</label><input type="text" placeholder="Gudang Lab Lt. 1 Lemari B3" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E7D4C5]" /></div>
            </div>

            <!-- Sistem Pre-Order -->
            <div class="p-5 rounded-2xl bg-[#FCF6F0] border-2 border-[#04786B] space-y-3 relative">
              <span class="absolute -top-2.5 right-4 px-2.5 py-0.5 rounded bg-[#04786B] text-white text-[9px] font-extrabold">OPSI TERPILIH UNIT MESIN</span>
              <div class="font-extrabold text-[#04786B] text-sm">✓ Sistem Pre-Order (PO) &amp; Fabrikasi</div>
              <p class="text-[11px] text-slate-600">Produk memerlukan siklus perakitan presisi, fabrikasi komponen oleh teknisi/mahasiswa lab, atau kalibrasi khusus sebelum diserahkan kepada pemesan.</p>
              <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-[10px] font-extrabold mb-1">Lead Time Fabrikasi *</label><input type="text" value="21 Hari Kerja" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E7D4C5] font-extrabold" /></div>
                <div><label class="block text-[10px] font-extrabold mb-1">Kapasitas Produksi Lab *</label><input type="text" value="3 Unit / Bulan" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E7D4C5] font-extrabold" /></div>
              </div>
              <div><label class="block text-[10px] font-extrabold mb-1">Fasilitas Fabrikasi / Lokasi Perakitan Lab *</label><input type="text" value="Bengkel Presisi Lab Fabrikasi & Manufaktur Gedung Direktorat" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E7D4C5] font-semibold" /></div>
              <div class="space-y-1.5 pt-1 text-[11px]">
                <label class="flex items-center gap-2"><input type="checkbox" checked class="accent-[#04786B]" /><span>Skema Termin DP 50% &amp; Pelunasan BAST Uji Fungsi</span></label>
                <label class="flex items-center gap-2"><input type="checkbox" checked class="accent-[#04786B]" /><span>Pembayaran Penuh di Muka via Virtual Account BLU PNJ</span></label>
                <label class="flex items-center gap-2"><input type="checkbox" class="accent-[#04786B]" /><span>SPK Kontrak Bertahap (Pengadaan Pemerintah / BUMN)</span></label>
              </div>
            </div>
          </div>

          <div class="p-4 rounded-2xl bg-[#FCF6F0] border border-[#E7D4C5] flex flex-wrap items-center justify-between gap-3">
            <div>
              <div class="font-extrabold text-slate-900">Opsi Tambahan: Buka Layanan Jasa Uji &amp; Sewa Fasilitas Alat Lab</div>
              <div class="text-[11px] text-slate-500">Sediakan opsi bagi mitra luar yang hanya ingin menyewa waktu pemakaian mesin CNC &amp; operator teknisi lab PNJ.</div>
            </div>
            <label class="inline-flex items-center gap-2 font-extrabold text-[#04786B] cursor-pointer"><input type="checkbox" checked class="accent-[#04786B] w-4 h-4" /><span>Aktif (Rp 450.000 / Jam)</span></label>
          </div>
        </div>

        <!-- 4. Estimasi Biaya -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-[#F0E2D6] space-y-4 text-xs">
          <div class="flex justify-between"><h2 class="text-base font-extrabold text-slate-900">4. Estimasi Struktur Biaya Awal (Costing Produksi)</h2><span class="text-[10px] text-slate-400">Mata Uang IDR (Rupiah)</span></div>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div><label class="block text-[10px] font-extrabold text-slate-500 mb-1">BIAYA BAHAN BAKU / KOMPONEN (HPP) *</label><input type="text" value="Rp 38.500.000" class="w-full px-4 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] font-extrabold text-sm" /><div class="text-[10px] text-slate-400 mt-1">Stepper motor, rangka baja, spindle, controller.</div></div>
            <div><label class="block text-[10px] font-extrabold text-slate-500 mb-1">BIAYA JASA TEKNISI &amp; UTILITAS LAB *</label><input type="text" value="Rp 7.500.000" class="w-full px-4 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] font-extrabold text-sm" /><div class="text-[10px] text-slate-400 mt-1">Honorarium perakitan PLP, listrik bengkel &amp; kalibrasi.</div></div>
            <div><label class="block text-[10px] font-extrabold text-[#04786B] mb-1">USULAN TARIF KOMERSIAL JURUSAN *</label><input type="text" value="Rp 55.000.000" class="w-full px-4 py-2.5 rounded-xl bg-[#E6F4F1]/60 border border-[#04786B] font-extrabold text-sm text-[#04786B]" /><div class="text-[10px] text-[#04786B] font-semibold mt-1">Margin BLU PNJ (15%) &bull; garansi servis jurusan 6 bulan.</div></div>
          </div>
        </div>

        <!-- 5. Berkas Pendukung -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-[#F0E2D6] space-y-4 text-xs">
          <h2 class="text-base font-extrabold text-slate-900">5. Berkas Pendukung &amp; Verifikasi Fisik</h2>
          <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="p-4 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3]"><div class="text-[9px] font-bold text-slate-400">PDF &bull; 4.2 MB</div><div class="font-extrabold mt-1">Proposal &amp; Spek Teknis</div><div class="text-[10px] text-[#04786B] font-mono">cnc-router-iot-v2.pdf</div><div class="text-[10px] font-bold text-[#04786B] mt-2">✓ Terunggah</div></div>
            <div class="p-4 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3]"><div class="text-[9px] font-bold text-slate-400">PDF &bull; 2.8 MB</div><div class="font-extrabold mt-1">Hasil Uji Logbook Lab</div><div class="text-[10px] text-[#04786B] font-mono">logbook-uji-spindle.pdf</div><div class="text-[10px] font-bold text-[#04786B] mt-2">✓ Terunggah</div></div>
            <div class="p-4 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3]"><div class="text-[9px] font-bold text-slate-400">JPG &bull; 1/4 Foto</div><div class="font-extrabold mt-1">Foto Prototipe Fisik</div><div class="text-[10px] text-slate-500 font-mono">cnc_unit_labmesin.jpg</div><div class="text-[10px] font-bold text-[#04786B] mt-2">✓ Terunggah</div></div>
            <label class="p-4 rounded-2xl border-2 border-dashed border-[#DFC7B4] bg-[#FCF9F6] flex flex-col items-center justify-center text-center cursor-pointer"><input type="file" class="hidden" /><div class="font-extrabold text-slate-800">Surat Kesiapan Lab</div><div class="text-[10px] text-slate-400">Tandatangan Ka. Lab (PDF)</div><span class="mt-2 px-3 py-1 rounded-lg bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">Pilih Berkas</span></label>
          </div>
        </div>

        <!-- Bottom Submit -->
        <div class="bg-[#F5E9DD] rounded-2xl p-5 border border-[#E7D4C5] flex flex-wrap items-center justify-between gap-4 text-xs">
          <label class="flex items-start gap-2.5 max-w-xl cursor-pointer">
            <input type="checkbox" checked required class="mt-0.5 accent-[#04786B] w-4 h-4" />
            <span class="text-slate-700">Saya menyatakan dengan sesungguhnya bahwa usulan inovasi ini orisinal karya sivitas akademika Jurusan Teknik Mesin PNJ, fasilitas laboratorium siap menunjang siklus pemenuhan, dan data spesifikasi telah divalidasi verifikator internal jurusan.</span>
          </label>
          <div class="flex items-center gap-2.5">
            <a href="{{ url('/preview-dashboard/p3m') }}" class="px-4 py-2.5 rounded-xl bg-white border border-[#E7D4C5] font-bold">Kembali</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white font-extrabold shadow-xs">Ajukan Inovasi ke Verifikasi Jurusan &amp; P3M &rarr;</button>
          </div>
        </div>
      </form>
    </main>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>
