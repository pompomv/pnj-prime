@extends('layouts.app')

@section('title', 'Tentang Kami - UPA-RTPU PNJ Prime')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 space-y-16">

  <!-- HERO SECTION -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
    <div class="lg:col-span-6 space-y-5">
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-[#ECD8C8] text-[#04786B] text-[10px] font-bold tracking-wider uppercase">
        <span class="w-1.5 h-1.5 rounded-full bg-[#04786B]"></span>
        Unit Penunjang Akademik • UPA-RTPU
      </span>

      <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-slate-900 leading-[1.15] tracking-tight">
        Tentang <span class="text-[#04786B] italic">UPA-RTPU PNJ</span>
      </h1>

      <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
        Didirikan berdasarkan <strong>Peraturan Menteri No. 83 Tahun 2022</strong> tentang Organisasi dan Tata Kerja Politeknik Negeri Jakarta sebagai pusat layanan terpadu hilirisasi karya terapan, kepemilikan paten/kekayaan intelektual, dan inkubasi ekosistem industri.
      </p>

      <!-- 3 Mini Badges -->
      <div class="grid grid-cols-3 gap-3 pt-1">
        <div class="bg-white rounded-xl p-3.5 border border-[#F0E2D6] shadow-2xs flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
            <i data-lucide="award" class="w-4 h-4"></i>
          </div>
          <div>
            <div class="text-xs font-bold text-slate-900">Terakreditasi</div>
            <div class="text-[10px] text-slate-400">Standar KAN</div>
          </div>
        </div>

        <div class="bg-white rounded-xl p-3.5 border border-[#F0E2D6] shadow-2xs flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
            <i data-lucide="cpu" class="w-4 h-4"></i>
          </div>
          <div>
            <div class="text-xs font-bold text-slate-900">Riset Terapan</div>
            <div class="text-[10px] text-slate-400">Inovasi Vokasi</div>
          </div>
        </div>

        <div class="bg-white rounded-xl p-3.5 border border-[#F0E2D6] shadow-2xs flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-[#FBECE0] text-[#8C5828] flex items-center justify-center shrink-0">
            <i data-lucide="handshake" class="w-4 h-4"></i>
          </div>
          <div>
            <div class="text-xs font-bold text-slate-900">Sinergi Industri</div>
            <div class="text-[10px] text-slate-400">Kemitraan B2B</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Image Card -->
    <div class="lg:col-span-6">
      <div class="relative rounded-2xl overflow-hidden bg-slate-900 shadow-lg border-4 border-white aspect-[16/10]">
        <img src="https://images.unsplash.com/photo-1581092334651-ddf26d9a09d0?auto=format&fit=crop&w=900&q=80"
             alt="Tim Riset dan Laboratorium UPA-RTPU PNJ"
             class="w-full h-full object-cover" />
        <div class="absolute bottom-3.5 left-3.5 right-3.5 sm:right-auto bg-white/95 backdrop-blur rounded-xl px-4 py-3 shadow-md border border-slate-100">
          <div class="text-[10px] font-bold uppercase tracking-wider text-[#04786B]">Kampus Baru UI Depok</div>
          <div class="text-xs font-extrabold text-slate-900 mt-0.5">
            Pusat Pengembangan Riset & Komersialisasi Karya Vokasi
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- TUGAS, POKOK & KEWENANGAN LEMBAGA -->
  <section class="space-y-6">
    <div>
      <span class="text-[10px] font-bold tracking-widest text-[#04786B] uppercase">Landasan & Mandat Organisasi</span>
      <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Tugas, Pokok & Kewenangan Lembaga</h2>
      <p class="text-xs text-slate-500 mt-1 max-w-2xl leading-relaxed">
        UPA-RTPU beroperasi di bawah Surat Keputusan Direktur No. 83/PL3/KP.08.00/2023 dengan memegang mandat strategis untuk menjembatani keilmuan menuju pemanfaatan berdaya guna tinggi.
      </p>
    </div>

    <!-- Mandat Quote Box -->
    <div class="bg-white rounded-2xl p-6 sm:p-7 border border-[#F0E2D6] shadow-2xs flex flex-col sm:flex-row items-start gap-5">
      <div class="w-12 h-12 rounded-2xl bg-[#04786B] text-white flex items-center justify-center shrink-0">
        <i data-lucide="landmark" class="w-6 h-6"></i>
      </div>
      <div class="space-y-2">
        <div class="text-[10px] font-bold tracking-widest text-[#04786B] uppercase">
          Mandat Utama PNJ • SK Direktur No. 83/2023
        </div>
        <blockquote class="text-sm sm:text-base font-bold text-slate-900 leading-relaxed">
          “Bertugas mengembangkan kegiatan dan hasil PNJ dalam bidang pendidikan, penelitian, dan pengabdian kepada masyarakat nasional maupun internasional, serta menjalin kemitraan terkait rekayasa teknologi dan produk unggulan.”
        </blockquote>
        <p class="text-xs text-slate-500 leading-relaxed">
          Mewujudkan kemandirian institusi pendidikan vokasi melalui pemanfaatan kapasitas infrastruktur riset lintas teknik, informatika, grafika, hingga tata niaga.
        </p>
      </div>
    </div>

    <!-- 3 Pillar Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white rounded-2xl p-6 border border-[#F0E2D6] shadow-2xs flex flex-col justify-between">
        <div>
          <span class="text-[10px] font-bold uppercase tracking-wider text-[#04786B]">Pilar 01</span>
          <h3 class="text-base font-bold text-slate-900 mt-1">Pendidikan & Pelatihan Terapan</h3>
          <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Penyelenggaraan sertifikasi kompetensi, transfer teknologi terapan, pendalaman keahlian vokasi khusus industri, serta pengembangan modul pelatihan bersertifikat.
          </p>
        </div>
        <div class="mt-5 pt-4 border-t border-slate-100">
          <a href="{{ url('/katalog') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#04786B] hover:underline">
            <span>Uji Kompetensi & Sertifikasi</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>
      </div>

      <div class="bg-white rounded-2xl p-6 border border-[#F0E2D6] shadow-2xs flex flex-col justify-between">
        <div>
          <span class="text-[10px] font-bold uppercase tracking-wider text-[#04786B]">Pilar 02</span>
          <h3 class="text-base font-bold text-slate-900 mt-1">Hilirisasi Riset & Paten</h3>
          <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Fasilitasi pelindungan Hak Kekayaan Intelektual (HKI), pendampingan pengembangan Produk Inovasi Terapan siap jual, hingga komersialisasi purwarupa laboratorium.
          </p>
        </div>
        <div class="mt-5 pt-4 border-t border-slate-100">
          <a href="{{ url('/katalog?kategori=produk') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#04786B] hover:underline">
            <span>Katalog Karya & Inovasi</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>
      </div>

      <div class="bg-white rounded-2xl p-6 border border-[#F0E2D6] shadow-2xs flex flex-col justify-between">
        <div>
          <span class="text-[10px] font-bold uppercase tracking-wider text-[#8C5828]">Pilar 03</span>
          <h3 class="text-base font-bold text-slate-900 mt-1">Pengabdian & Kemitraan Strategis</h3>
          <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Kolaborasi penyelesaian masalah teknis industri, kemitraan strategis pemerintah, penyediaan jasa pengujian laboratorium terakreditasi, serta inkubasi start-up kampus.
          </p>
        </div>
        <div class="mt-5 pt-4 border-t border-slate-100">
          <a href="{{ url('/katalog?kategori=lab') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#04786B] hover:underline">
            <span>Kolaborasi Lembaga & Mitra</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- FOKUS PEMETAAN & PENGEMBANGAN -->
  <section class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
      <div>
        <span class="text-[10px] font-bold tracking-widest text-[#04786B] uppercase">Fokus Layanan & Riset Terapan</span>
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">Fokus Pemetaan & Pengembangan</h2>
        <p class="text-xs text-slate-500 mt-1 max-w-2xl leading-relaxed">
          Skema kurasi komprehensif untuk menjaring dan mentransformasi produk riset civitas akademika PNJ menjadi portofolio unggulan berdaya saing tinggi.
        </p>
      </div>
      <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-[#E7D4C5] text-xs font-bold text-[#04786B] shrink-0 self-start md:self-auto">
        <i data-lucide="layers" class="w-4 h-4"></i>
        TKT Level 6 s.d. 9
      </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Step 01 -->
      <div class="bg-white rounded-2xl p-6 border border-[#F0E2D6] shadow-2xs flex flex-col justify-between space-y-4">
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <div class="w-9 h-9 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
              <i data-lucide="search-check" class="w-4 h-4"></i>
            </div>
            <span class="text-xl font-extrabold text-slate-200">01</span>
          </div>
          <h3 class="text-base font-bold text-slate-900">Identifikasi Produk & Instrumen</h3>
          <p class="text-xs text-slate-500 leading-relaxed">
            Inventarisasi menyeluruh terhadap karya cipta, prototipe fungsional laboratorium, dan perangkat lunak terapan serta pengukuran tingkat kesiapan teknologi (TKT).
          </p>
          <ul class="space-y-1.5 text-[11px] text-slate-600 pt-1">
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#04786B]"></i>Audit Instrumen Terukur & Kalibrasi</li>
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#04786B]"></i>Inventarisasi Hak Kekayaan Intelektual</li>
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#04786B]"></i>Pengukuran Kesiapterapan Teknologi</li>
          </ul>
        </div>
        <div class="px-3.5 py-2 rounded-xl bg-[#FAF4EE] text-[#8C5828] text-[11px] font-bold text-center">
          Produk Terapan & Instrumen Terapan
        </div>
      </div>

      <!-- Step 02 -->
      <div class="bg-white rounded-2xl p-6 border border-[#F0E2D6] shadow-2xs flex flex-col justify-between space-y-4">
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <div class="w-9 h-9 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
              <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
            </div>
            <span class="text-xl font-extrabold text-slate-200">02</span>
          </div>
          <h3 class="text-base font-bold text-slate-900">Analisis & Kategorisasi Riset</h3>
          <p class="text-xs text-slate-500 leading-relaxed">
            Pemetaan kesesuaian terhadap kebutuhan industri, standarisasi mutu terapan, pengujian laboratorium terakreditasi, serta evaluasi tarif BLU yang kompetitif.
          </p>
          <ul class="space-y-1.5 text-[11px] text-slate-600 pt-1">
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#04786B]"></i>Kurasi Kelayakan oleh Tim P3M</li>
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#04786B]"></i>Standarisasi Mutu Pengujian ISO/IEC</li>
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#04786B]"></i>Penetapan Tarif Komersial BLU</li>
          </ul>
        </div>
        <div class="px-3.5 py-2 rounded-xl bg-[#FAF4EE] text-[#8C5828] text-[11px] font-bold text-center">
          Kajian, Teknik Rekayasa & Uji Lab
        </div>
      </div>

      <!-- Step 03 -->
      <div class="bg-white rounded-2xl p-6 border border-[#F0E2D6] shadow-2xs flex flex-col justify-between space-y-4">
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <div class="w-9 h-9 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
              <i data-lucide="rocket" class="w-4 h-4"></i>
            </div>
            <span class="text-xl font-extrabold text-slate-200">03</span>
          </div>
          <h3 class="text-base font-bold text-slate-900">Memperkuat Daya Saing Institusi</h3>
          <p class="text-xs text-slate-500 leading-relaxed">
            Mendorong hilirisasi inovasi kampus langsung ke pasar kebutuhan industri nasional serta menjalin kesepakatan kemitraan strategis yang berkesinambungan.
          </p>
          <ul class="space-y-1.5 text-[11px] text-slate-600 pt-1">
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#04786B]"></i>Publikasi Katalog Etalase PNJ Prime</li>
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#04786B]"></i>Kemitraan Lisensi & Pengadaan B2B</li>
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#04786B]"></i>Pelaporan Akuntabel Kas BLU PNJ</li>
          </ul>
        </div>
        <div class="px-3.5 py-2 rounded-xl bg-[#E6F4F1] text-[#04786B] text-[11px] font-bold text-center">
          Produk Unggulan PNJ (PNJ Prime)
        </div>
      </div>
    </div>

    <!-- Lab Strip Banner -->
    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-[#F0E2D6] shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
          <i data-lucide="building-2" class="w-4 h-4"></i>
        </div>
        <div>
          <div class="text-xs font-bold text-slate-900">Laboratorium & Bengkel Rekayasa Terpadu</div>
          <div class="text-[11px] text-slate-500">
            Berlokasi di Gedung Direktorat & Bengkel Terpadu Kampus UI Depok, dilengkapi instrumen analisis fluida hingga prototipe embedded.
          </div>
        </div>
      </div>
      <span class="px-3 py-1 rounded-full bg-[#FBECE0] text-[#8C5828] text-[10px] font-bold shrink-0 self-start sm:self-auto">
        Terakreditasi KAN ISO/IEC 17025
      </span>
    </div>
  </section>

  <!-- BOTTOM CTA CARD -->
  <section class="bg-white rounded-2xl p-8 sm:p-10 border border-[#F0E2D6] shadow-2xs text-center space-y-4">
    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold uppercase tracking-wider">
      Katalog Resmi PNJ Prime
    </span>
    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 max-w-xl mx-auto leading-tight">
      Dukung Inovasi Terapan Karya Sivitas Akademika PNJ
    </h2>
    <p class="text-xs sm:text-sm text-slate-500 max-w-2xl mx-auto leading-relaxed">
      Kunjungi katalog resmi untuk pengadaan produk teknologi, alat peraga, riset formulasi, dan layanan pengujian laboratorium yang siap diterapkan secara nyata.
    </p>
    <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
      <a href="{{ url('/katalog') }}"
         class="inline-flex items-center gap-2 bg-[#04786B] hover:bg-[#036257] text-white font-bold text-xs sm:text-sm px-6 py-3 rounded-xl shadow-sm transition">
        <span>Jelajahi Katalog Unggulan</span>
        <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </a>
      <a href="{{ url('/bantuan') }}"
         class="inline-flex items-center gap-2 bg-white hover:bg-[#FAF6F2] text-slate-800 border border-[#E7D4C5] font-semibold text-xs sm:text-sm px-6 py-3 rounded-xl transition">
        <i data-lucide="phone-call" class="w-4 h-4 text-[#04786B]"></i>
        <span>Hubungi Kami</span>
      </a>
    </div>
  </section>

</div>
@endsection