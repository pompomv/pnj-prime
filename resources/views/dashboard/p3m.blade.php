<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pengelolaan & Verifikasi Usulan Inovasi Jurusan - P3M PNJ Prime</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBF0E6; color: #1E293B; }</style>
</head>
<body class="min-h-screen flex bg-[#FBF0E6] text-slate-800 antialiased">

  <!-- SIDEBAR PANEL JURUSAN / P3M -->
  <aside class="w-64 bg-[#F9EFE6] border-r border-[#EAD9CA] flex flex-col justify-between shrink-0 sticky top-0 h-screen">
    <div class="p-5 space-y-5">
      <a href="{{ url('/beranda') }}" class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-[#04786B] text-white font-extrabold text-sm flex items-center justify-center shadow-2xs">P</div>
        <div>
          <div class="text-sm font-extrabold text-slate-900 leading-none">PNJ Prime</div>
          <div class="text-[8px] font-extrabold tracking-wider uppercase text-[#04786B] mt-1">Sentra Inovasi Vokasi</div>
        </div>
      </a>

      <div class="px-3 py-1.5 rounded-xl bg-[#EFE2D4] text-[10px] font-extrabold text-slate-700 flex items-center gap-2">
        <i data-lucide="building-2" class="w-3.5 h-3.5 text-[#04786B]"></i>
        <span>Panel Jurusan Teknik Mesin</span>
      </div>

      <nav class="space-y-1 text-xs font-semibold">
        <a href="{{ url('/preview-dashboard/pimpinan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="layout-grid" class="w-4 h-4 text-slate-400"></i><span>Ringkasan Dasbor</span></a>

        <a href="{{ url('/preview-dashboard/p3m') }}" class="flex items-center justify-between px-3.5 py-3 rounded-xl bg-[#04786B] text-white font-bold shadow-xs">
          <span class="flex items-center gap-3"><i data-lucide="folder-check" class="w-4 h-4"></i><span>Kelola Usulan Jurusan</span></span>
          <span class="px-2 py-0.5 rounded-full bg-white text-[#04786B] text-[10px] font-extrabold">4</span>
        </a>

        <a href="{{ url('/preview-dashboard/p3m/ajukan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80 hover:text-[#04786B]"><i data-lucide="plus-circle" class="w-4 h-4 text-slate-400"></i><span>Ajukan Inovasi Baru</span></a>
        <a href="{{ url('/preview-dashboard/rtpu') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="book-open" class="w-4 h-4 text-slate-400"></i><span>Katalog Produk Jurusan</span></a>
        <a href="{{ url('/preview-dashboard/pimpinan/transaksi') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="bar-chart-3" class="w-4 h-4 text-slate-400"></i><span>Laporan &amp; Rekapitulasi</span></a>
      </nav>
    </div>

    <div class="p-4 space-y-2.5">
      <div class="p-3.5 rounded-2xl bg-[#EFE2D4] border border-[#E2D1C0] text-xs">
        <div class="text-[9px] font-extrabold uppercase tracking-wider text-[#04786B]">Status Unit Jurusan</div>
        <div class="font-extrabold text-slate-900 mt-0.5">Jurusan Teknik Mesin</div>
        <div class="text-[10px] text-[#04786B] font-semibold mt-0.5">&bull; 6 Laboratorium Terhubung</div>
      </div>

      <div class="grid grid-cols-2 gap-2 text-[11px] font-bold">
        <button type="button" class="py-2 rounded-xl bg-white border border-[#EAD9CA] text-slate-600 hover:text-[#04786B]">Pengaturan</button>
        <a href="{{ url('/beranda') }}" class="py-2 rounded-xl bg-white border border-[#EAD9CA] text-rose-600 text-center">Keluar</a>
      </div>
    </div>
  </aside>

  <!-- MAIN AREA -->
  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-[#FBF0E6]/95 backdrop-blur border-b border-[#EAD9CA] px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
      <div class="relative w-full max-w-md">
        <input type="text" onkeyup="filterUsulanP3m(this.value)" placeholder="Cari inovasi, usulan laboratorium, prototipe, atau berkas pengujian..."
               class="w-full pl-9 pr-4 py-2 rounded-xl bg-white border border-[#EAD9CA] text-xs focus:outline-none focus:border-[#04786B]" />
        <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
      </div>

      <div class="flex items-center gap-3">
        <button type="button" class="p-2 rounded-xl bg-white border border-[#EAD9CA] text-slate-600"><i data-lucide="bell" class="w-4 h-4"></i></button>
        <div class="flex items-center gap-2.5 pl-2 border-l border-[#EAD9CA]">
          <div class="text-right hidden sm:block">
            <div class="text-xs font-extrabold text-slate-900 leading-none">Ir. Bambang Triyono, M.T.</div>
            <div class="text-[10px] text-slate-500 mt-0.5">Koordinator Riset &amp; Inovasi Jurusan Teknik Mesin</div>
          </div>
          <div class="w-9 h-9 rounded-full bg-[#04786B] text-white flex items-center justify-center"><i data-lucide="user" class="w-4 h-4"></i></div>
        </div>
      </div>
    </header>

    <main class="p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
      <!-- Title & Actions -->
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div class="space-y-1 max-w-2xl">
          <nav class="flex items-center gap-1.5 text-[11px] text-slate-500 font-medium">
            <span>Beranda Jurusan</span><span>&gt;</span><span>Inovasi Masuk</span><span>&gt;</span><span class="text-[#04786B] font-bold">Verifikasi Usulan Jurusan</span>
          </nav>
          <div class="flex items-center gap-2.5">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pengelolaan &amp; Verifikasi Usulan Inovasi Jurusan</h1>
            <span class="px-2.5 py-0.5 rounded bg-[#EFE2D4] text-[10px] font-extrabold text-slate-700 shrink-0">SIKLUS I &bull; 2025</span>
          </div>
          <p class="text-xs text-slate-600">
            Verifikasi kelayakan berkas teknis, kesiapan prototipe (TRL), dan ketersediaan fasilitas laboratorium internal Jurusan Teknik Mesin sebelum direkomendasikan ke P3M (LPPM) PNJ.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
          <button type="button" onclick="alert('Mengunduh seluruh berkas usulan (ZIP)...')" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white border border-[#E7D4C5] text-xs font-bold text-slate-700 hover:bg-[#FCF6F0]">
            <i data-lucide="download" class="w-3.5 h-3.5 text-[#04786B]"></i>
            <span>Unduh Berkas Usulan (ZIP)</span>
          </button>
          <a href="{{ url('/preview-dashboard/p3m/ajukan') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold shadow-xs transition">
            <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
            <span>+ Usulkan Inovasi Baru Jurusan</span>
          </a>
        </div>
      </div>

      <!-- 4 SUMMARY CARDS -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
          <div class="text-[10px] font-extrabold uppercase text-slate-400">Total Usulan Masuk</div>
          <div class="text-3xl font-extrabold text-slate-900 mt-1.5">14</div>
          <div class="text-[11px] text-slate-500 mt-1">Dari 6 laboratorium aktif Jurusan Teknik Mesin</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
          <div class="text-[10px] font-extrabold uppercase text-slate-400">Menunggu Verifikasi</div>
          <div class="flex items-center gap-2 mt-1.5">
            <span class="text-3xl font-extrabold text-slate-900">4</span>
            <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[9px] font-extrabold">PRIORITAS</span>
          </div>
          <div class="text-[11px] text-slate-500 mt-1">Perlu ditinjau minggu ini sebelum tenggat</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
          <div class="text-[10px] font-extrabold uppercase text-slate-400">Diteruskan ke P3M</div>
          <div class="text-3xl font-extrabold text-[#04786B] mt-1.5">8</div>
          <div class="text-[11px] text-slate-500 mt-1">Lolos kurasi jurusan, antre penetapan tarif P3M</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
          <div class="text-[10px] font-extrabold uppercase text-slate-400">Perlu Revisi Lab</div>
          <div class="text-3xl font-extrabold text-rose-600 mt-1.5">2</div>
          <div class="text-[11px] text-slate-500 mt-1">Butuh pembaruan dokumen uji fungsi lab</div>
        </div>
      </div>

      <!-- NOTICE BANNER -->
      <div class="bg-[#F5E9DD] rounded-2xl p-4 border border-[#E5D3C3] flex items-start gap-3 text-xs">
        <div class="w-8 h-8 rounded-xl bg-white text-[#04786B] flex items-center justify-center shrink-0 mt-0.5">
          <i data-lucide="shield-check" class="w-4 h-4"></i>
        </div>
        <div>
          <div class="font-extrabold text-slate-900">Pemberitahuan Wewenang Admin Jurusan <span class="ml-2 px-2 py-0.5 rounded bg-white text-[#04786B] text-[9px]">SK Direktur PNJ No. 04/2025</span></div>
          <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">
            Sesuai ketetapan kurasi, usulan inovasi dengan kesiapan prototipe minimal TRL 6 dan kelengkapan uji fungsi laboratorium wajib diverifikasi maksimal dalam <strong>5 hari kerja</strong> sebelum batas penutupan periode kurasi P3M Gelombang I.
          </p>
        </div>
      </div>

      <!-- SPLIT WORKSPACE: LEFT TABLE (8 COL) + RIGHT VERIFICATION PANEL (4 COL) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left 8 Col: Filter & Daftar Usulan -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
          <div class="p-5 border-b border-slate-100 space-y-3">
            <input type="text" onkeyup="filterUsulanP3m(this.value)" placeholder="Cari kode (#JTM-INV-...), nama dosen pengusul, lab, atau kata kunci inovasi..."
                   class="w-full px-4 py-2 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs" />

            <div class="flex flex-wrap gap-1.5 text-xs">
              <button type="button" onclick="filterP3mTab('all', this)" class="p3m-tab px-3 py-1.5 rounded-xl bg-[#FCF6F0] text-slate-600 font-semibold">Semua Usulan (14)</button>
              <button type="button" onclick="filterP3mTab('menunggu', this)" class="p3m-tab px-3 py-1.5 rounded-xl bg-[#04786B] text-white font-bold">Menunggu Verifikasi (4)</button>
              <button type="button" onclick="filterP3mTab('diteruskan', this)" class="p3m-tab px-3 py-1.5 rounded-xl bg-[#FCF6F0] text-slate-600 font-semibold">Diteruskan ke P3M (8)</button>
              <button type="button" onclick="filterP3mTab('revisi', this)" class="p3m-tab px-3 py-1.5 rounded-xl bg-[#FCF6F0] text-slate-600 font-semibold">Perlu Revisi Internal (2)</button>
            </div>
          </div>

          <div class="divide-y divide-slate-100">
            @php
              $usulans = [
                ['no'=>'#01','kode'=>'#JTM-INV-2025-014','tgl'=>'24 Feb 2025','judul'=>'Mesin Pencacah Limbah Plastik Portabel Skala UMKM Terintegrasi Motor Listrik Hemat Daya','dosen'=>'Dr. Eng. Ir. Taufik Hidayat, M.T.','lab'=>'Lab. Manufaktur Cerdas & Otomasi','skema'=>'Pre-Order (14 Hari)','trl'=>'TRL 7 - Uji Lapangan','haki'=>'Paten ID #S00202401','berkas'=>'4/4 Berkas (100%)','cat'=>'menunggu','status'=>'Menunggu Verifikasi'],
                ['no'=>'#02','kode'=>'#JTM-INV-2025-013','tgl'=>'22 Feb 2025','judul'=>'Alat Pemipil Jagung Otomatis Berbasis Energi Biomassa untuk Sentra Tani Mandiri','dosen'=>'Ir. Hendra Kusuma, Ph.D.','lab'=>'Lab. Konversi Energi & Termal','skema'=>'Sewa & Pre-Order','trl'=>'TRL 6 - Prototype Demo','haki'=>'Paten Proses Review','berkas'=>'3/4 Berkas (75%)','cat'=>'menunggu','status'=>'Menunggu Verifikasi'],
                ['no'=>'#03','kode'=>'#JTM-INV-2025-010','tgl'=>'19 Feb 2025','judul'=>'Mesin CNC Mini Desktop 3-Axis Presisi Tinggi untuk Prototyping PCB Laboratorium','dosen'=>'Agus Wibowo, S.T., M.Eng.','lab'=>'Lab. Mekanik Presisi & Desain','skema'=>'Siap Pakai / Ready Stock','trl'=>'TRL 8 - Sistem Teruji','haki'=>'Hak Cipta Desain Industri','berkas'=>'4/4 Berkas (100%)','cat'=>'diteruskan','status'=>'Diteruskan ke P3M'],
                ['no'=>'#04','kode'=>'#JTM-INV-2025-008','tgl'=>'15 Feb 2025','judul'=>'Katup Pneumatik Paduan Aluminium Khusus Tahan Korosi Air Laut untuk Aplikasi Maritim','dosen'=>'Dr. Rina Murtiningsih, S.T., M.T.','lab'=>'Lab. Material Maju & Metalurgi','skema'=>'Pre-Order Fabrikasi','trl'=>'TRL 6 - Uji Siklus','haki'=>'Draft Paten Sederhana','berkas'=>'2/4 Berkas (50%)','cat'=>'revisi','status'=>'Perlu Revisi Lab'],
              ];
            @endphp

            @foreach ($usulans as $u)
              <div data-cat="{{ $u['cat'] }}" onclick="selectUsulanP3m('{{ $u['kode'] }}', '{{ $u['tgl'] }}', '{{ $u['judul'] }}', '{{ $u['dosen'] }}', '{{ $u['lab'] }}')"
                   class="p3m-row p-5 hover:bg-[#FCF9F6] cursor-pointer transition flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="space-y-1.5 max-w-md">
                  <div class="flex items-center gap-2 text-[10px] font-extrabold">
                    <span class="text-slate-400">{{ $u['no'] }}</span>
                    <span class="font-mono text-[#04786B]">{{ $u['kode'] }}</span>
                    <span class="text-slate-400">&bull; {{ $u['tgl'] }}</span>
                  </div>
                  <div class="text-sm font-extrabold text-slate-900 leading-snug">{{ $u['judul'] }}</div>
                  <div class="text-[11px] text-slate-600">Ketua Pengusul: <strong>{{ $u['dosen'] }}</strong></div>
                  <div class="flex flex-wrap gap-1.5 pt-1 text-[10px] font-bold">
                    <span class="px-2 py-0.5 rounded bg-[#FCF3EB] text-slate-700">{{ $u['lab'] }}</span>
                    <span class="px-2 py-0.5 rounded bg-[#E6F4F1] text-[#04786B]">{{ $u['skema'] }}</span>
                  </div>
                </div>

                <div class="flex sm:flex-col items-end justify-between gap-2 shrink-0 text-right">
                  <span class="px-2.5 py-1 rounded-lg bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">{{ $u['trl'] }}</span>
                  <span class="text-[10px] font-bold text-slate-500">{{ $u['berkas'] }}</span>
                  @if ($u['cat'] === 'menunggu')
                    <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 text-[10px] font-extrabold">&bull; {{ $u['status'] }}</span>
                  @elseif ($u['cat'] === 'diteruskan')
                    <span class="px-2.5 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">&bull; {{ $u['status'] }}</span>
                  @else
                    <span class="px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 text-[10px] font-extrabold">&bull; {{ $u['status'] }}</span>
                  @endif
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <!-- Right 4 Col: Panel Verifikasi Internal -->
        <div class="lg:col-span-4 space-y-5">
          <div class="bg-white rounded-3xl p-5 border border-[#E7D4C5] shadow-2xs space-y-4">
            <div class="flex items-center justify-between text-xs">
              <span class="font-extrabold text-[#04786B] uppercase tracking-wider">Panel Verifikasi Internal</span>
              <span class="px-2 py-0.5 rounded bg-[#E6F4F1] text-[#04786B] text-[9px] font-extrabold">Aktif Diperiksa</span>
            </div>

            <div>
              <div class="flex justify-between text-[10px] text-slate-400">
                <span>Kode Usulan: <strong id="panelKode" class="text-[#04786B] font-mono">#JTM-INV-2025-014</strong></span>
                <span id="panelTgl">Diajukan: 24 Feb 2025</span>
              </div>
              <h2 id="panelJudul" class="text-sm font-extrabold text-slate-900 mt-1">Mesin Pencacah Limbah Plastik Portabel Skala UMKM</h2>
              <div id="panelDosen" class="text-[11px] text-slate-600 mt-1">Dr. Eng. Ir. Taufik Hidayat, M.T.</div>
              <div id="panelLab" class="text-[11px] text-slate-500">Lab. Manufaktur Cerdas &amp; Otomasi</div>
            </div>

            <div class="grid grid-cols-2 gap-2">
              <div class="relative h-24 rounded-xl overflow-hidden bg-slate-800">
                <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=400&q=80" class="w-full h-full object-cover opacity-80" />
                <span class="absolute bottom-1.5 left-1.5 px-1.5 py-0.5 rounded bg-slate-950/80 text-white text-[9px] font-bold">Prototipe TRL 7</span>
              </div>
              <div class="relative h-24 rounded-xl overflow-hidden bg-slate-800">
                <img src="https://images.unsplash.com/photo-1565043666747-69f6646db940?auto=format&fit=crop&w=400&q=80" class="w-full h-full object-cover opacity-80" />
                <span class="absolute bottom-1.5 left-1.5 px-1.5 py-0.5 rounded bg-slate-950/80 text-white text-[9px] font-bold">Fasilitas Lab</span>
              </div>
            </div>

            <div class="space-y-2 text-xs">
              <div class="flex justify-between font-extrabold text-slate-800"><span>Kriteria Validasi Jurusan</span><span class="text-[#04786B]">4/4 Terpenuhi</span></div>
              <div class="p-2.5 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] text-[11px]">✓ <strong>Kesesuaian Rumpun Keilmuan Mesin</strong></div>
              <div class="p-2.5 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] text-[11px]">✓ <strong>Kapasitas Fasilitas Lab Memadai</strong></div>
              <div class="p-2.5 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] text-[11px]">✓ <strong>Skema Pre-Order &amp; Biaya Realistis</strong></div>
              <div class="p-2.5 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] text-[11px]">✓ <strong>Bebas Sengketa Hak Cipta / Paten</strong></div>
            </div>

            <div>
              <label class="block text-xs font-extrabold text-slate-800 mb-1">Catatan Rekomendasi Jurusan ke P3M</label>
              <textarea rows="3" class="w-full px-3 py-2 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-[11px]">Invensi telah melalui uji operasional 40 jam nonstop di Lab Manufaktur Cerdas. Komponen penggerak telah distandarisasi lokal. Direkomendasikan penuh untuk penetapan tarif P3M.</textarea>
            </div>

            <div class="space-y-2 pt-1 text-xs">
              <button type="button" onclick="alert('Usulan ' + document.getElementById('panelKode').textContent + ' berhasil diverifikasi dan diteruskan ke P3M (LPPM) PNJ!')"
                      class="w-full py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white font-extrabold shadow-xs">
                ✓ Verifikasi &amp; Teruskan ke P3M
              </button>
              <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="alert('Undangan klarifikasi lab dikirim.')" class="py-2 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] font-bold text-slate-700">Klarifikasi Lab</button>
                <button type="button" onclick="alert('Permintaan revisi dikirim ke dosen pengusul.')" class="py-2 rounded-xl bg-rose-50 border border-rose-200 font-bold text-rose-700">Minta Revisi</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

  <script>
    lucide.createIcons();
    function filterUsulanP3m(q){ const t=q.toLowerCase(); document.querySelectorAll('.p3m-row').forEach(r => r.style.display = r.textContent.toLowerCase().includes(t) ? '' : 'none'); }
    function filterP3mTab(cat, btn){
      document.querySelectorAll('.p3m-tab').forEach(b => { b.className = 'p3m-tab px-3 py-1.5 rounded-xl bg-[#FCF6F0] text-slate-600 font-semibold'; });
      btn.className = 'p3m-tab px-3 py-1.5 rounded-xl bg-[#04786B] text-white font-bold';
      document.querySelectorAll('.p3m-row').forEach(r => r.style.display = (cat==='all' || r.dataset.cat===cat) ? '' : 'none');
    }
    function selectUsulanP3m(kode, tgl, judul, dosen, lab){
      document.getElementById('panelKode').textContent = kode;
      document.getElementById('panelTgl').textContent = 'Diajukan: ' + tgl;
      document.getElementById('panelJudul').textContent = judul;
      document.getElementById('panelDosen').textContent = dosen;
      document.getElementById('panelLab').textContent = lab;
    }
  </script>
</body>
</html>
