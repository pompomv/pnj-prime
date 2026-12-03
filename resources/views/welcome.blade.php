@extends('layouts.app')

@section('title', 'Beranda Utama - PNJ Prime')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 space-y-16">

  <!-- HERO SECTION -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
    <!-- Left Content -->
    <div class="lg:col-span-7 space-y-5">
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-[#ECD8C8] text-[#04786B] text-[10px] font-bold tracking-wider uppercase shadow-2xs">
        <span class="w-1.5 h-1.5 rounded-full bg-[#04786B]"></span>
        #Hilirisasi Riset & Vokasi Terapan
      </span>

      <h1 class="text-2xl sm:text-4xl lg:text-[40px] font-extrabold text-slate-900 leading-[1.18] tracking-tight">
        Hilirisasi Inovasi & Layanan Riset Terapan Politeknik Negeri Jakarta
      </h1>

      <p class="text-xs sm:text-sm text-slate-600 max-w-xl leading-relaxed">
        Akses produk teknologi terapan berlisensi, pengujian laboratorium terakreditasi KAN, dan sertifikasi keahlian vokasi terintegrasi langsung dari civitas akademika PNJ.
      </p>

      <!-- Hero CTA Buttons -->
      <div class="flex flex-wrap items-center gap-3 pt-1">
        <a href="{{ url('/katalog') }}"
           class="inline-flex items-center gap-2 bg-[#04786B] hover:bg-[#036257] text-white font-semibold text-xs sm:text-sm px-5 py-3 rounded-xl shadow-sm transition">
          <span>Jelajahi Katalog Lengkap</span>
          <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
        <a href="{{ url('/katalog?kategori=lab') }}"
           class="inline-flex items-center gap-2 bg-white hover:bg-[#FAF6F2] text-slate-800 border border-[#E7D4C5] font-semibold text-xs sm:text-sm px-5 py-3 rounded-xl transition">
          <i data-lucide="flask-conical" class="w-4 h-4 text-[#04786B]"></i>
          <span>Konsultasi Layanan Lab</span>
        </a>
      </div>

      <!-- 3 Key Metrics -->
      <div class="grid grid-cols-3 gap-3 sm:gap-4 pt-3 max-w-lg">
        <div class="bg-white/95 rounded-xl p-3.5 sm:p-4 border border-[#F0E2D6] shadow-2xs hover:-translate-y-1 hover:shadow-md hover:border-[#04786B]/40 transition duration-200">
          <div class="text-lg sm:text-2xl font-extrabold text-[#04786B]">45<span class="text-sm">+</span></div>
          <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">Paten Terdaftar & Teruji</div>
        </div>
        <div class="bg-white/95 rounded-xl p-3.5 sm:p-4 border border-[#F0E2D6] shadow-2xs hover:-translate-y-1 hover:shadow-md hover:border-[#04786B]/40 transition duration-200">
          <div class="text-lg sm:text-2xl font-extrabold text-[#04786B]">12</div>
          <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">Lab Terakreditasi KAN</div>
        </div>
        <div class="bg-white/95 rounded-xl p-3.5 sm:p-4 border border-[#F0E2D6] shadow-2xs hover:-translate-y-1 hover:shadow-md hover:border-[#04786B]/40 transition duration-200">
          <div class="text-lg sm:text-2xl font-extrabold text-[#04786B]">200<span class="text-sm">+</span></div>
          <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">Mitra Industri & Instansi</div>
        </div>
      </div>
    </div>

    <!-- Right Visual Card -->
    <div class="lg:col-span-5">
      <div class="group relative rounded-2xl overflow-hidden bg-slate-900 shadow-xl border-4 border-white aspect-[4/3] hover:shadow-2xl transition duration-300">
        <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=900&q=80"
             alt="Laboratorium Riset Terapan PNJ"
             class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500 ease-out" />

        <!-- Floating ISO Badge -->
        <div class="absolute bottom-3.5 left-3.5 right-3.5 bg-white/95 backdrop-blur-md rounded-xl p-3.5 shadow-lg border border-slate-100 flex items-center justify-between gap-3 group-hover:-translate-y-0.5 transition-transform duration-300">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
              <i data-lucide="award" class="w-5 h-5"></i>
            </div>
            <div>
              <div class="text-xs font-bold text-slate-900">Standar Mutu ISO/IEC 17025</div>
              <div class="text-[11px] text-slate-500">Audit resmi Komite Akreditasi Nasional</div>
            </div>
          </div>
          <span class="px-2.5 py-1 rounded-md bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold uppercase shrink-0">
            BLU PNJ
          </span>
        </div>
      </div>
    </div>
  </section>

  <!-- KATEGORI LAYANAN UNGGULAN -->
  <section class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
      <div>
        <span class="text-[10px] font-bold tracking-widest text-[#04786B] uppercase">Pusat Layanan Terpadu</span>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">Kategori Layanan Unggulan</h2>
      </div>
      <p class="text-xs text-slate-500 max-w-md leading-relaxed">
        Solusi komprehensif mulai dari transfer teknologi terapan, uji presisi metrologi, hingga upskilling sumber daya manusia.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- Card 1 -->
      <div class="bg-white rounded-2xl p-6 sm:p-7 border border-[#F0E2D6] shadow-2xs hover:shadow-md transition flex flex-col justify-between">
        <div>
          <div class="w-11 h-11 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center mb-4">
            <i data-lucide="cpu" class="w-5 h-5"></i>
          </div>
          <h3 class="text-base sm:text-lg font-bold text-slate-900">Produk Riset & Inovasi Terapan</h3>
          <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Teknologi tepat guna, modul sistem kendali cerdas, serta purwarupa siap produksi massal yang telah melalui uji kelayakan komersial.
          </p>
        </div>
        <div class="mt-5 pt-4 border-t border-slate-100">
          <a href="{{ url('/katalog?kategori=produk') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#04786B] hover:underline">
            <span>Lihat di Katalog</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="bg-white rounded-2xl p-6 sm:p-7 border border-[#F0E2D6] shadow-2xs hover:shadow-md transition flex flex-col justify-between">
        <div>
          <div class="w-11 h-11 rounded-xl bg-[#FBECE0] text-[#9A5B25] flex items-center justify-center mb-4">
            <i data-lucide="flask-conical" class="w-5 h-5"></i>
          </div>
          <h3 class="text-base sm:text-lg font-bold text-slate-900">Jasa, Penyewaan Pengujian Lab & Kalibrasi</h3>
          <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Pengujian sifat mekanik, emisi akustik, kalibrasi sensor, serta sertifikasi material sesuai standar regulasi nasional & global.
          </p>
        </div>
        <div class="mt-5 pt-4 border-t border-slate-100">
          <a href="{{ url('/katalog?kategori=lab') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#04786B] hover:underline">
            <span>Lihat di Katalog</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- SOROTAN INOVASI TERKINI -->
  <section class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
      <div>
        <span class="text-[10px] font-bold tracking-widest text-[#04786B] uppercase">Kurasi Terbaik</span>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">Sorotan Inovasi Terkini</h2>
        <p class="text-xs text-slate-500 mt-1 max-w-xl">
          Cuplikan teknologi siap implementasi dan instrumen pengujian dengan rekam jejak sertifikasi resmi dari laboratorium vokasi PNJ.
        </p>
      </div>
      <a href="{{ url('/katalog') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#04786B] hover:underline shrink-0">
        <span>Lihat Semua di Katalog Produk</span>
        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <!-- Spotlight 1 -->
      <article class="bg-white rounded-2xl overflow-hidden border border-[#F0E2D6] shadow-2xs hover:shadow-md transition flex flex-col">
        <div class="relative h-44 bg-slate-200">
          <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80"
               alt="Sistem IoT Monitoring CNC" class="w-full h-full object-cover" />
          <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-white/95 text-[#04786B] text-[10px] font-bold">
            Teknologi Terapan
          </span>
        </div>
        <div class="p-5 flex-1 flex flex-col justify-between">
          <div>
            <div class="flex items-center gap-1.5 text-[11px] text-slate-400 font-medium">
              <i data-lucide="building" class="w-3 h-3"></i>
              <span>Jurusan Teknik Elektro PNJ</span>
            </div>
            <h3 class="text-sm font-bold text-slate-900 mt-1.5">Sistem IoT Monitoring CNC</h3>
            <p class="text-xs text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">
              Pemantauan getaran, suhu spindel, dan efisiensi OEE mesin bubut & milling secara real-time.
            </p>
          </div>
          <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between">
            <div>
              <div class="text-[10px] text-slate-400">Status Lisensi</div>
              <div class="text-xs font-bold text-[#04786B]">Ready to Deploy</div>
            </div>
            <a href="{{ url('/katalog') }}" class="px-3 py-1.5 rounded-lg bg-[#FAF2EA] hover:bg-[#F3E4D6] text-[#8C5828] text-xs font-semibold transition">
              Detail Unit
            </a>
          </div>
        </div>
      </article>

      <!-- Spotlight 2 -->
      <article class="bg-white rounded-2xl overflow-hidden border border-[#F0E2D6] shadow-2xs hover:shadow-md transition flex flex-col">
        <div class="relative h-44 bg-slate-200">
          <img src="https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=700&q=80"
               alt="Solar Tracker Controller" class="w-full h-full object-cover" />
          <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-white/95 text-[#04786B] text-[10px] font-bold">
            Energi Terbarukan
          </span>
        </div>
        <div class="p-5 flex-1 flex flex-col justify-between">
          <div>
            <div class="flex items-center gap-1.5 text-[11px] text-slate-400 font-medium">
              <i data-lucide="building" class="w-3 h-3"></i>
              <span>Jurusan Teknik Elektro PNJ</span>
            </div>
            <h3 class="text-sm font-bold text-slate-900 mt-1.5">Solar Tracker Controller</h3>
            <p class="text-xs text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">
              Kontroler pelacak matahari presisi sumbu ganda otomatis dengan peningkatan penyerapan daya hingga 28%.
            </p>
          </div>
          <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between">
            <div>
              <div class="text-[10px] text-slate-400">Status Paten</div>
              <div class="text-xs font-bold text-[#04786B]">Terdaftar DJKI</div>
            </div>
            <a href="{{ url('/katalog') }}" class="px-3 py-1.5 rounded-lg bg-[#FAF2EA] hover:bg-[#F3E4D6] text-[#8C5828] text-xs font-semibold transition">
              Detail Unit
            </a>
          </div>
        </div>
      </article>

      <!-- Spotlight 3 -->
      <article class="bg-white rounded-2xl overflow-hidden border border-[#F0E2D6] shadow-2xs hover:shadow-md transition flex flex-col">
        <div class="relative h-44 bg-slate-200">
          <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=700&q=80"
               alt="Uji Kalibrasi Presisi" class="w-full h-full object-cover" />
          <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-white/95 text-[#8C5828] text-[10px] font-bold">
            Layanan Laboratorium
          </span>
        </div>
        <div class="p-5 flex-1 flex flex-col justify-between">
          <div>
            <div class="flex items-center gap-1.5 text-[11px] text-slate-400 font-medium">
              <i data-lucide="flask-conical" class="w-3 h-3"></i>
              <span>Laboratorium Metrologi Terpadu</span>
            </div>
            <h3 class="text-sm font-bold text-slate-900 mt-1.5">Uji Kalibrasi Presisi</h3>
            <p class="text-xs text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">
              Verifikasi dimensi metrologi mikrometer, load cell, dan termokopel dengan sertifikat sah terakreditasi.
            </p>
          </div>
          <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between">
            <div>
              <div class="text-[10px] text-slate-400">Waktu Pengujian</div>
              <div class="text-xs font-bold text-[#04786B]">3–5 Hari Kerja</div>
            </div>
            <a href="{{ url('/katalog') }}" class="px-3 py-1.5 rounded-lg bg-[#FAF2EA] hover:bg-[#F3E4D6] text-[#8C5828] text-xs font-semibold transition">
              Detail Unit
            </a>
          </div>
        </div>
      </article>
    </div>
  </section>

  <!-- ALUR TRANSAKSI & VERIFIKASI RESMI -->
  <section id="alur-transaksi" class="space-y-8 pt-2">
    <div class="text-center max-w-xl mx-auto">
      <span class="text-[10px] font-bold tracking-widest text-[#04786B] uppercase">Tata Kelola Akuntabel</span>
      <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">Alur Transaksi & Verifikasi Resmi</h2>
      <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
        Pemanfaatan aset inovasi dan jasa pengujian dilindungi regulasi resmi BLU (Badan Layanan Umum) Kementerian Pendidikan dengan audit transparan.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      <!-- Step 1 -->
      <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
        <div class="flex items-center justify-between mb-4">
          <span class="w-8 h-8 rounded-lg bg-[#FBECE0] text-[#8C5828] text-xs font-extrabold flex items-center justify-center">01</span>
          <i data-lucide="shopping-bag" class="w-4 h-4 text-slate-400"></i>
        </div>
        <h3 class="text-sm font-bold text-slate-900">Pilih Produk & Layanan</h3>
        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
          Eksplorasi spesifikasi teknis purwarupa, layanan kalibrasi, atau modul silabus pelatihan di katalog resmi kami.
        </p>
      </div>

      <!-- Step 2 -->
      <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
        <div class="flex items-center justify-between mb-4">
          <span class="w-8 h-8 rounded-lg bg-[#FBECE0] text-[#8C5828] text-xs font-extrabold flex items-center justify-center">02</span>
          <i data-lucide="user-check" class="w-4 h-4 text-slate-400"></i>
        </div>
        <h3 class="text-sm font-bold text-slate-900">Verifikasi Akun & Legalitas</h3>
        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
          Pengisian profil instansi atau perorangan untuk penyesuaian klausul MoU, NDA lisensi, atau dokumen SPK pengujian lab.
        </p>
      </div>

      <!-- Step 3 -->
      <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
        <div class="flex items-center justify-between mb-4">
          <span class="w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] text-xs font-extrabold flex items-center justify-center">03</span>
          <i data-lucide="landmark" class="w-4 h-4 text-slate-400"></i>
        </div>
        <h3 class="text-sm font-bold text-slate-900">Pembayaran Billing BLU Resmi</h3>
        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
          Penerbitan kode Virtual Account atau Surat Setoran Elektronik ke kas resmi BLU Politeknik Negeri Jakarta.
        </p>
      </div>

      <!-- Step 4 -->
      <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
        <div class="flex items-center justify-between mb-4">
          <span class="w-8 h-8 rounded-lg bg-[#04786B] text-white text-xs font-extrabold flex items-center justify-center">04</span>
          <i data-lucide="file-check-2" class="w-4 h-4 text-[#04786B]"></i>
        </div>
        <h3 class="text-sm font-bold text-slate-900">Serah Terima & BAST</h3>
        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
          Penyampaian sertifikat uji kalibrasi, pengiriman modul purwarupa teknologi, serta penandatanganan BAST sah.
        </p>
      </div>
    </div>
  </section>

  <!-- BOTTOM CTA BANNER -->
  <section class="rounded-2xl bg-gradient-to-r from-[#04786B] to-[#035C52] p-7 sm:p-10 text-white shadow-md flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
    <div class="space-y-2.5 max-w-2xl">
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-white text-[10px] font-semibold">
        <i data-lucide="handshake" class="w-3.5 h-3.5"></i>
        Kemitraan Strategis Kampus Vokasi
      </span>
      <h2 class="text-xl sm:text-2xl font-extrabold">Siap Berkolaborasi dengan Kampus Vokasi PNJ?</h2>
      <p class="text-xs sm:text-sm text-emerald-50/90 leading-relaxed">
        Dapatkan skema kerja sama khusus riset terapan, uji laboratorium rutin, dan pengembangan prototipe berbasis kebutuhan lapangan bersama tim dosen ahli & teknisi bersertifikat.
      </p>
    </div>

    <div class="flex flex-col items-start lg:items-end gap-2 shrink-0">
      <a href="{{ url('/bantuan') }}"
         class="inline-flex items-center gap-2 bg-white hover:bg-emerald-50 text-[#04786B] font-bold text-xs sm:text-sm px-5 py-3 rounded-xl shadow-sm transition">
        <i data-lucide="message-square" class="w-4 h-4"></i>
        <span>Hubungi Layanan Mitra</span>
      </a>
      <span class="text-[10px] text-emerald-100/80">Respon teknis & proposal kerja sama dalam 1x24 jam kerja</span>
    </div>
  </section>

</div>
@endsection