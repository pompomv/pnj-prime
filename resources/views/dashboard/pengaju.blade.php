<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dasbor Peneliti & Inovasi - PNJ Prime</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #FBF0E6;
      color: #1E293B;
    }
  </style>
</head>

<body class="min-h-screen flex bg-[#FBF0E6] text-slate-800 antialiased">

  <!-- LEFT SIDEBAR -->
  <aside
    class="w-64 bg-[#F9EFE6] border-r border-[#EAD9CA] flex flex-col justify-between shrink-0 sticky top-0 h-screen">
    <div class="p-5 space-y-5">
      <!-- Logo -->
      <a href="{{ url('/beranda') }}" class="flex items-center gap-3">
        <div
          class="w-9 h-9 rounded-xl bg-[#04786B] text-white font-extrabold text-sm flex items-center justify-center shadow-2xs">
          P
        </div>
        <div>
          <div class="text-sm font-extrabold text-slate-900 leading-none">PNJ Prime</div>
          <div class="text-[9px] font-bold tracking-wider uppercase text-slate-400 mt-1">Research Office</div>
        </div>
      </a>

      <!-- Internal Portal Badge -->
      <div
        class="px-3 py-1.5 rounded-xl bg-white border border-[#EAD9CA] inline-flex items-center gap-2 text-[11px] font-bold text-slate-700 shadow-2xs">
        <span class="w-2 h-2 rounded-full bg-[#04786B]"></span>
        <span>Internal Portal</span>
      </div>

      <!-- Navigation Links -->
      <nav class="space-y-1.5 text-xs font-semibold">
        <a href="{{ url('/preview-dashboard/pengaju') }}"
          class="flex items-center gap-3 px-3.5 py-3 rounded-xl bg-[#04786B] text-white font-bold shadow-xs">
          <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
          <span>Dasbor</span>
        </a>

        <a href="{{ url('/preview-dashboard/pengaju/ajukan') }}"
          class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80 hover:text-[#04786B] transition">
          <i data-lucide="plus-circle" class="w-4 h-4 text-slate-400"></i>
          <span>Ajukan Inovasi</span>
        </a>

        <a href="{{ url('/preview-dashboard/pengaju/riwayat') }}"
          class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80 hover:text-[#04786B] transition">
          <i data-lucide="history" class="w-4 h-4 text-slate-400"></i>
          <span>Riwayat</span>
        </a>
      </nav>
    </div>

    <!-- Bottom Academic Tier Badge & Back Link -->
    <div class="p-4 space-y-2.5">
      <div
        class="px-3.5 py-2.5 rounded-xl bg-white border border-[#EAD9CA] flex items-center justify-between text-[11px] shadow-2xs">
        <span class="inline-flex items-center gap-1.5 font-bold text-slate-700">
          <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#04786B]"></i>
          Academic Tier 1
        </span>
        <span class="font-extrabold text-[#04786B]">2025</span>
      </div>

      <a href="{{ url('/beranda') }}"
        class="flex items-center justify-center gap-1.5 py-2 rounded-xl text-[11px] font-semibold text-slate-500 hover:text-[#04786B] hover:bg-white/60 transition">
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
        <span>Kembali ke Portal Utama</span>
      </a>
    </div>
  </aside>

  <!-- RIGHT MAIN AREA -->
  <div class="flex-1 flex flex-col min-w-0 justify-between">

    <!-- TOP HEADER -->
    <header
      class="h-16 bg-[#FBF0E6]/95 backdrop-blur border-b border-[#EAD9CA] px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
      <div
        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-[#EAD9CA] text-xs font-bold text-slate-700 shadow-2xs">
        <i data-lucide="graduation-cap" class="w-3.5 h-3.5 text-[#04786B]"></i>
        <span>PNJ Prime Internal Research Portal</span>
      </div>

      <div class="flex items-center gap-3">
        <button type="button" onclick="document.getElementById('searchRiwayatInput').focus()"
          class="p-2 rounded-xl hover:bg-white text-slate-600 transition" title="Cari Usulan">
          <i data-lucide="search" class="w-4 h-4"></i>
        </button>

        <button type="button"
          onclick="alert('Notifikasi: Usulan #PNJ-INV-2025-039 membutuhkan revisi berkas TRL sebelum 10 Nov 2025.')"
          class="relative p-2 rounded-xl hover:bg-white text-slate-600 transition">
          <i data-lucide="bell" class="w-4 h-4"></i>
          <span class="w-2 h-2 rounded-full bg-[#04786B] absolute top-1.5 right-1.5"></span>
        </button>

        <div class="flex items-center gap-2.5 pl-2 border-l border-[#EAD9CA]">
          <div class="text-right hidden sm:block">
            <div class="text-xs font-extrabold text-slate-900 leading-none">
              {{ isset($user) ? $user->name : 'Dr. Aris Sudarsono' }}
            </div>
            <div class="text-[10px] text-slate-500 mt-0.5">Peneliti Utama</div>
          </div>
          <div class="w-9 h-9 rounded-full bg-[#04786B] text-white flex items-center justify-center">
            <i data-lucide="user" class="w-4 h-4"></i>
          </div>
        </div>
      </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">

      <!-- Breadcrumb & Title -->
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="space-y-1">
          <nav class="flex items-center gap-1.5 text-[11px] text-slate-500 font-medium">
            <a href="{{ url('/beranda') }}" class="hover:text-[#04786B]">Beranda</a>
            <span>&gt;</span>
            <span>Portal Riset Internal</span>
            <span>&gt;</span>
            <span class="text-[#04786B] font-bold">Dasbor Peneliti</span>
          </nav>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Dasbor Peneliti &amp; Inovasi</h1>
          <p class="text-xs text-slate-600">
            Kelola pengajuan invensi teknologi terapan, riset vokasi, dan status verifikasi komersialisasi PNJ Prime.
          </p>
        </div>

        <div
          class="px-3.5 py-2 rounded-xl bg-white border border-[#EAD9CA] inline-flex items-center gap-2 text-[11px] font-extrabold text-[#04786B] shadow-2xs shrink-0">
          <span class="w-2 h-2 rounded-full bg-[#04786B]"></span>
          <span>Tahun Sidang Riset 2025/2026</span>
        </div>
      </div>

      <!-- 4 SUMMARY STAT CARDS -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1 -->
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs flex items-center justify-between">
          <div>
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Total Pengajuan</div>
            <div class="flex items-baseline gap-1.5 mt-2">
              <span class="text-3xl font-extrabold text-slate-900">8</span>
              <span class="text-xs font-semibold text-slate-500">Inovasi</span>
            </div>
          </div>
          <div class="w-11 h-11 rounded-2xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
            <i data-lucide="flask-conical" class="w-5 h-5"></i>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs flex items-center justify-between">
          <div>
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Menunggu Verifikasi</div>
            <div class="flex items-baseline gap-1.5 mt-2">
              <span class="text-3xl font-extrabold text-slate-900">2</span>
              <span class="text-xs font-semibold text-slate-500">Usulan</span>
            </div>
          </div>
          <div class="w-11 h-11 rounded-2xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
            <i data-lucide="clipboard-check" class="w-5 h-5"></i>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs flex items-center justify-between">
          <div>
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Butuh Revisi</div>
            <div class="flex items-baseline gap-1.5 mt-2">
              <span class="text-3xl font-extrabold text-rose-600">1</span>
              <span class="text-xs font-semibold text-slate-500">Berkas</span>
            </div>
          </div>
          <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
            <i data-lucide="file-warning" class="w-5 h-5"></i>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs flex items-center justify-between">
          <div>
            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Lolos &amp; Siap Rilis</div>
            <div class="flex items-baseline gap-1.5 mt-2">
              <span class="text-3xl font-extrabold text-[#04786B]">5</span>
              <span class="text-xs font-semibold text-[#04786B]">Komersialisasi</span>
            </div>
          </div>
          <div class="w-11 h-11 rounded-2xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
            <i data-lucide="badge-check" class="w-5 h-5"></i>
          </div>
        </div>
      </div>

      <!-- MIDDLE GRID: QUICK SUBMISSION FORM (LEFT 8 COL) + SIDEBAR INFO (RIGHT 4 COL) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left Form Card -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 sm:p-7 border border-[#F0E2D6] shadow-2xs space-y-5">
          <div class="flex items-start justify-between gap-3">
            <div class="flex items-start gap-3">
              <div class="w-9 h-9 rounded-xl bg-[#04786B] text-white flex items-center justify-center shrink-0 mt-0.5">
                <i data-lucide="file-plus-2" class="w-4 h-4"></i>
              </div>
              <div>
                <h2 class="text-lg font-extrabold text-slate-900">Pengajuan Inovasi Baru</h2>
                <p class="text-xs text-slate-500">
                  Lengkapi informasi invensi teknologi terapan sebelum ditinjau tim kurasi dan inkubasi PNJ.
                </p>
              </div>
            </div>
            <a href="{{ url('/preview-dashboard/pengaju/ajukan') }}"
              class="text-[11px] font-extrabold text-[#04786B] hover:underline shrink-0">
              Mode Formulir Lengkap &rarr;
            </a>
          </div>

          <form
            onsubmit="event.preventDefault(); alert('Usulan inovasi baru berhasil dikirim ke antrean Kurator P3M PNJ!');"
            class="space-y-4">
            <!-- Judul Inovasi -->
            <div>
              <div class="flex items-center justify-between mb-1.5">
                <label class="text-xs font-extrabold text-slate-800">Judul Inovasi <span
                    class="text-rose-500">*</span></label>
                <span class="text-[10px] text-slate-400">Maks. 120 Karakter</span>
              </div>
              <input type="text" required maxlength="120"
                placeholder="Contoh: Sistem IoT Monitoring Getaran Mesin Presisi Berbasis AI"
                class="w-full px-4 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs focus:outline-none focus:border-[#04786B]" />
              <p class="text-[10px] text-slate-400 mt-1">Gunakan nama teknis yang ringkas, jelas, dan merefleksikan
                fungsi terapan invensi.</p>
            </div>

            <!-- Kategori & TRL -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-extrabold text-slate-800 mb-1.5">
                  Kategori Bidang Keahlian <span class="text-rose-500">*</span>
                </label>
                <select
                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#04786B]">
                  <option>Teknologi Manufaktur &amp; Otomasi</option>
                  <option>Energi Terbarukan &amp; Konversi Daya</option>
                  <option>Teknologi Informasi, IoT &amp; AI</option>
                  <option>Infrastruktur Sipil &amp; Material Cerdas</option>
                </select>
              </div>

              <div>
                <label class="block text-xs font-extrabold text-slate-800 mb-1.5">
                  Estimasi Tingkat Kesiapterapan (TRL) <span class="text-rose-500">*</span>
                </label>
                <select
                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#04786B]">
                  <option>TRL 6 - Prototipe Tervalidasi di Lingkungan Relevan</option>
                  <option>TRL 5 - Validasi Komponen di Lab Terakreditasi</option>
                  <option>TRL 7 - Demonstrasi Sistem di Lingkungan Operasional</option>
                  <option>TRL 8 - Sistem Lengkap &amp; Terkualifikasi Siap Produksi</option>
                </select>
              </div>
            </div>

            <!-- Deskripsi Komprehensif -->
            <div>
              <label class="block text-xs font-extrabold text-slate-800 mb-1.5">
                Deskripsi Komprehensif <span class="text-rose-500">*</span>
              </label>
              <textarea rows="4" required
                placeholder="Jelaskan latar belakang inovasi, spesifikasi teknis, keunggulan dibanding produk yang ada, serta potensi komersialisasi untuk industri/publik..."
                class="w-full px-4 py-3 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs focus:outline-none focus:border-[#04786B]"></textarea>
              <p class="text-[10px] text-slate-400 mt-1">Uraikan pula kesiapan lisensi paten atau hak cipta jika telah
                terdaftar di DJKI.</p>
            </div>

            <!-- Upload Dokumen -->
            <div>
              <label class="block text-xs font-extrabold text-slate-800 mb-1.5">
                Dokumen Pendukung &amp; Foto Prototipe <span class="text-rose-500">*</span>
              </label>
              <label
                class="block border-2 border-dashed border-[#DFC7B4] bg-[#FCF6F0] hover:bg-[#F7EDE3] rounded-2xl p-6 text-center cursor-pointer transition">
                <input type="file" class="hidden" multiple />
                <div
                  class="w-10 h-10 rounded-full bg-white text-[#04786B] flex items-center justify-center mx-auto mb-2 shadow-2xs">
                  <i data-lucide="cloud-upload" class="w-5 h-5"></i>
                </div>
                <div class="text-xs font-extrabold text-slate-800">Tarik &amp; lepas file dokumen proposal atau foto
                  prototipe</div>
                <div class="text-[11px] text-slate-500 mt-0.5">atau klik untuk menelusuri penyimpanan lokal. Format
                  didukung: PDF, DOCX, JPG, PNG (Maks. 20 MB).</div>
                <span
                  class="inline-block mt-3 px-4 py-1.5 rounded-lg bg-[#EBD7C6] text-[#5E3B1E] text-[11px] font-bold">
                  Pilih Berkas Komputer
                </span>
              </label>

              <!-- Attached Files Preview -->
              <div class="mt-3 space-y-2">
                <div
                  class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] text-xs">
                  <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
                      <i data-lucide="file-text" class="w-4 h-4"></i>
                    </div>
                    <div>
                      <div class="font-bold text-slate-800">Proposal_Teknis_IoT_Monitoring_v2.pdf</div>
                      <div class="text-[10px] text-slate-400">3.4 MB &bull; Dokumen Lengkap Pengujian</div>
                    </div>
                  </div>
                  <button type="button" onclick="this.parentElement.remove()"
                    class="text-slate-400 hover:text-rose-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                  </button>
                </div>

                <div
                  class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] text-xs">
                  <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
                      <i data-lucide="image" class="w-4 h-4"></i>
                    </div>
                    <div>
                      <div class="font-bold text-slate-800">Foto_Prototipe_Fisik_Lab.png</div>
                      <div class="text-[10px] text-slate-400">1.8 MB &bull; Dokumentasi Alat Skala 1:1</div>
                    </div>
                  </div>
                  <button type="button" onclick="this.parentElement.remove()"
                    class="text-slate-400 hover:text-rose-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                  </button>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-3 flex flex-wrap items-center justify-center sm:justify-end gap-3">
              <button type="button" onclick="alert('Draf usulan inovasi disimpan ke penyimpanan lokal.')"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-[#E7D4C5] hover:bg-[#FCF6F0] text-xs font-extrabold text-slate-700 transition">
                <i data-lucide="save" class="w-3.5 h-3.5 text-[#04786B]"></i>
                <span>Simpan Draf</span>
              </button>
              <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold shadow-xs transition">
                <span>Kirim Pengajuan Inovasi</span>
                <i data-lucide="send" class="w-3.5 h-3.5"></i>
              </button>
            </div>
          </form>
        </div>

        <!-- Right Sidebar Cards -->
        <div class="lg:col-span-4 space-y-5">
          <!-- Kriteria Penilaian Kurasi -->
          <div class="bg-white rounded-3xl p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
            <div class="flex items-center gap-2 text-sm font-extrabold text-slate-900">
              <i data-lucide="clipboard-list" class="w-4 h-4 text-[#04786B]"></i>
              <span>Kriteria Penilaian Kurasi</span>
            </div>
            <p class="text-[11px] text-slate-500 leading-relaxed">
              Setiap pengajuan dievaluasi berdasarkan 3 parameter utama Lembaga Penelitian &amp; Pengabdian Masyarakat
              (LPPM) PNJ:
            </p>

            <div class="space-y-3">
              <div class="p-3.5 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3] flex items-start gap-3">
                <span
                  class="w-6 h-6 rounded-lg bg-[#04786B] text-white text-xs font-extrabold flex items-center justify-center shrink-0">1</span>
                <div>
                  <div class="text-xs font-extrabold text-slate-900">Kebaruan &amp; Orisinalitas</div>
                  <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">Bebas sengketa HKI dan memiliki diferensiasi
                    teknologi.</p>
                </div>
              </div>

              <div class="p-3.5 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3] flex items-start gap-3">
                <span
                  class="w-6 h-6 rounded-lg bg-[#04786B] text-white text-xs font-extrabold flex items-center justify-center shrink-0">2</span>
                <div>
                  <div class="text-xs font-extrabold text-slate-900">Kematangan TRL (Min. TRL 5)</div>
                  <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">Prototipe telah diuji pada lingkungan
                    laboratorium terakreditasi.</p>
                </div>
              </div>

              <div class="p-3.5 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3] flex items-start gap-3">
                <span
                  class="w-6 h-6 rounded-lg bg-[#04786B] text-white text-xs font-extrabold flex items-center justify-center shrink-0">3</span>
                <div>
                  <div class="text-xs font-extrabold text-slate-900">Relevansi Kebutuhan Industri</div>
                  <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">Menyasar solusi nyata mitra industri
                    nasional atau institusi daerah.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Jadwal Sidang Kurasi Terdekat -->
          <div class="bg-white rounded-3xl p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
            <h3 class="text-sm font-extrabold text-slate-900">Jadwal Sidang Kurasi Terdekat</h3>

            <div class="p-3.5 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3] flex items-center gap-3.5">
              <div
                class="w-12 h-12 rounded-xl bg-[#04786B] text-white flex flex-col items-center justify-center shrink-0">
                <span class="text-[9px] font-bold uppercase tracking-wider">NOV</span>
                <span class="text-base font-extrabold leading-none mt-0.5">14</span>
              </div>
              <div>
                <div class="text-xs font-extrabold text-slate-900">Sidang Panel Riset Gelombang IV</div>
                <div class="text-[11px] text-slate-500 mt-0.5">Batas pengiriman berkas: 10 Nov 2025</div>
              </div>
            </div>

            <div class="flex items-start gap-2 text-[11px] text-slate-500">
              <i data-lucide="info" class="w-4 h-4 text-[#04786B] shrink-0 mt-0.5"></i>
              <span>Hasil review diumumkan dalam 7 hari kerja setelah sidang panel.</span>
            </div>
          </div>
        </div>

      </div>

      <!-- BOTTOM TABLE: STATUS PENGAJUAN TERBARU -->
      <section class="bg-white rounded-3xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
          <div>
            <h2 class="text-base font-extrabold text-slate-900">Status Pengajuan Terbaru</h2>
            <p class="text-xs text-slate-500">Daftar invensi teknologi yang diajukan beserta status kurasi dari tim
              kurator riset.</p>
          </div>

          <!-- Filter Tabs -->
          <div class="flex flex-wrap items-center gap-1.5 text-xs">
            <button type="button" onclick="filterPengajuStatus('all', this)"
              class="pengaju-tab px-3.5 py-1.5 rounded-xl bg-[#04786B] text-white font-bold transition">
              Semua Status (8)
            </button>
            <button type="button" onclick="filterPengajuStatus('menunggu', this)"
              class="pengaju-tab px-3.5 py-1.5 rounded-xl bg-[#FCF6F0] text-slate-600 hover:bg-[#F3E6DA] font-semibold transition">
              Menunggu (2)
            </button>
            <button type="button" onclick="filterPengajuStatus('revisi', this)"
              class="pengaju-tab px-3.5 py-1.5 rounded-xl bg-[#FCF6F0] text-slate-600 hover:bg-[#F3E6DA] font-semibold transition">
              Butuh Revisi (1)
            </button>
            <button type="button" onclick="filterPengajuStatus('lolos', this)"
              class="pengaju-tab px-3.5 py-1.5 rounded-xl bg-[#FCF6F0] text-slate-600 hover:bg-[#F3E6DA] font-semibold transition">
              Lolos (5)
            </button>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr
                class="border-b border-slate-100 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 bg-[#FCF9F6]">
                <th class="py-3.5 px-6">ID &amp; Judul Inovasi</th>
                <th class="py-3.5 px-4">Laboratorium / Rumpun</th>
                <th class="py-3.5 px-4">Kesiapterapan</th>
                <th class="py-3.5 px-4">Update Terakhir</th>
                <th class="py-3.5 px-4">Status Kurasi</th>
                <th class="py-3.5 px-6 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @php
                $items = [
                  ['id' => '#PNJ-INV-2025-042', 'judul' => 'Sistem IoT Monitoring Getaran Mesin Presisi', 'tgl' => '24 Oktober 2025', 'lab' => 'Lab. Manufaktur Cerdas', 'jurusan' => 'Teknik Mesin', 'trl' => 'TRL 6 (Uji Nyata)', 'update' => '27 Okt 2025', 'cat' => 'lolos', 'status' => 'Lolos Kurasi & Komersialisasi'],
                  ['id' => '#PNJ-INV-2025-048', 'judul' => 'Alat Uji Emisi Portabel Skala Industri Ringan', 'tgl' => '02 November 2025', 'lab' => 'Lab. Konversi Energi', 'jurusan' => 'Teknik Elektro', 'trl' => 'TRL 5 (Lab Relevan)', 'update' => '03 Nov 2025', 'cat' => 'menunggu', 'status' => 'Menunggu Telaah Ahli'],
                  ['id' => '#PNJ-INV-2025-039', 'judul' => 'Smart Microgrid Controller Tenaga Surya Kampus', 'tgl' => '18 Oktober 2025', 'lab' => 'Lab. Otomasi & Daya', 'jurusan' => 'Teknik Elektro', 'trl' => 'TRL 6 (Prototipe)', 'update' => '01 Nov 2025', 'cat' => 'revisi', 'status' => 'Butuh Revisi Berkas TRL'],
                  ['id' => '#PNJ-INV-2025-031', 'judul' => 'Modul Pelatihan PLC Vokasi Terintegrasi SCADA', 'tgl' => '08 Oktober 2025', 'lab' => 'Lab. Komputer Terapan', 'jurusan' => 'Teknik Informatika', 'trl' => 'TRL 7 (Operasional)', 'update' => '19 Okt 2025', 'cat' => 'lolos', 'status' => 'Lolos Kurasi & Komersialisasi'],
                ];
              @endphp

              @foreach ($items as $item)
                <tr data-cat="{{ $item['cat'] }}" class="pengaju-row hover:bg-[#FCF9F6] transition">
                  <td class="py-4 px-6 max-w-xs">
                    <div class="font-mono text-[10px] font-extrabold text-[#04786B]">{{ $item['id'] }}</div>
                    <div class="font-extrabold text-slate-900 mt-0.5">{{ $item['judul'] }}</div>
                    <div class="text-[10px] text-slate-400 mt-0.5">Diajukan: {{ $item['tgl'] }}</div>
                  </td>
                  <td class="py-4 px-4">
                    <div class="font-bold text-slate-800">{{ $item['lab'] }}</div>
                    <div class="text-[10px] text-slate-400">{{ $item['jurusan'] }}</div>
                  </td>
                  <td class="py-4 px-4 whitespace-nowrap">
                    <span class="px-2.5 py-1 rounded-lg bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">
                      {{ $item['trl'] }}
                    </span>
                  </td>
                  <td class="py-4 px-4 text-slate-600 whitespace-nowrap">{{ $item['update'] }}</td>
                  <td class="py-4 px-4 whitespace-nowrap">
                    @if ($item['cat'] === 'lolos')
                      <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#04786B]"></span> {{ $item['status'] }}
                      </span>
                    @elseif ($item['cat'] === 'menunggu')
                      <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 text-[10px] font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> {{ $item['status'] }}
                      </span>
                    @else
                      <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 text-rose-700 text-[10px] font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> {{ $item['status'] }}
                      </span>
                    @endif
                  </td>
                  <td class="py-4 px-6 text-right whitespace-nowrap">
                    @if ($item['cat'] === 'revisi')
                      <a href="{{ url('/preview-dashboard/pengaju/ajukan') }}"
                        class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-[11px] font-extrabold transition">
                        Edit Usulan
                      </a>
                    @else
                      <a href="{{ url('/preview-dashboard/pengaju/riwayat') }}"
                        class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-white border border-[#E7D4C5] hover:bg-[#FCF6F0] text-[11px] font-bold text-slate-700 transition">
                        Detail
                      </a>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div
          class="px-6 py-3.5 bg-[#FCF9F6] border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
          <span>Menampilkan 4 dari 8 inovasi terdaftar</span>
          <a href="{{ url('/preview-dashboard/pengaju/riwayat') }}"
            class="font-extrabold text-[#04786B] hover:underline">
            Lihat Seluruh Riwayat Pengajuan &rarr;
          </a>
        </div>
      </section>

    </main>
  </div>

  <script>
    lucide.createIcons();

    function filterPengajuStatus(cat, btn) {
      document.querySelectorAll('.pengaju-tab').forEach(t => {
        t.classList.remove('bg-[#04786B]', 'text-white', 'font-bold');
        t.classList.add('bg-[#FCF6F0]', 'text-slate-600', 'font-semibold');
      });
      btn.classList.remove('bg-[#FCF6F0]', 'text-slate-600', 'font-semibold');
      btn.classList.add('bg-[#04786B]', 'text-white', 'font-bold');

      document.querySelectorAll('.pengaju-row').forEach(row => {
        row.style.display = (cat === 'all' || row.dataset.cat === cat) ? '' : 'none';
      });
    }
  </script>
</body>

</html>