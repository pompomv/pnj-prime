@extends('layouts.app')

@php
  $hasBackendModel = isset($inovasi) && is_object($inovasi);
  $judulProduk = $hasBackendModel ? $inovasi->judul : 'Modul Trainer PLC & IoT Terintegrasi Industri 4.0 (Unit Ready Stock)';
  $fotoUtama = ($hasBackendModel && !empty($inovasi->url_foto_prototipe))
      ? $inovasi->url_foto_prototipe
      : 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1000&q=80';
  $hargaBase = ($hasBackendModel && isset($inovasi->harga_jual)) ? (int) $inovasi->harga_jual : 18500000;
  $stokUnit = ($hasBackendModel && isset($inovasi->stok)) ? (int) $inovasi->stok : 8;
  $youtubeEmbedUrl = ($hasBackendModel && !empty($inovasi->youtube_embed_url))
      ? $inovasi->youtube_embed_url
      : 'https://www.youtube.com/embed/dQw4w9WgXcQ';
  $hasDbVideo = $hasBackendModel && !empty($inovasi->youtube_embed_url);
@endphp

@section('title', $judulProduk . ' - PNJ Prime')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-8">

  <!-- Sub-Navigation & Breadcrumb Bar -->
  <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[#EAD9CA]">
    <nav class="flex items-center gap-1.5 text-[11px] text-slate-500">
      <a href="{{ url('/beranda') }}" class="hover:text-[#04786B]">Beranda</a>
      <span>></span>
      <a href="{{ url('/katalog') }}" class="hover:text-[#04786B]">Katalog Produk</a>
      <span>></span>
      <span class="text-[#04786B] font-bold">Unit Ready Stock</span>
    </nav>

    <div class="flex items-center gap-2 text-[11px]">
      <span class="text-slate-400">Lihat versi pengadaan PO/Sewa:</span>
      <a href="{{ url('/detail-produk-po') }}" class="font-bold text-[#04786B] hover:underline">
        Mesin CNC Router (PO & Sewa) →
      </a>
    </div>
  </div>

  <!-- PRODUCT TOP HEADER -->
  <div class="space-y-2.5">
    <div class="flex flex-wrap items-center gap-2">
      <span class="px-2.5 py-1 rounded-md bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold uppercase tracking-wider">
        Katalog Produk RTPU - BLU PNJ
      </span>
      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-bold">
        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
        Stok Tersedia ({{ $stokUnit }} Unit)
      </span>
      <span class="text-[11px] font-mono text-slate-400">Kode Produk: PNJ-EL-2026-041</span>
    </div>

    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight max-w-4xl">
      {{ $judulProduk }}
    </h1>

    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
      <div class="inline-flex items-center gap-1">
        <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400 text-amber-400"></i>
        <span class="font-bold text-slate-800">4.9</span>
        <span>(38 Ulasan Institusi & SMK Mitra)</span>
      </div>
      <span>•</span>
      <span class="font-medium text-slate-600">SK Direktur No. 112/PL3/2026</span>
    </div>
  </div>

  <!-- MAIN 2-COLUMN GRID -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

    <!-- LEFT COLUMN: GALLERY & TABS (8 Cols) -->
    <div class="lg:col-span-8 space-y-6">

      <!-- Gallery Card -->
      <div class="bg-white rounded-2xl p-4 sm:p-5 border border-[#F0E2D6] shadow-2xs space-y-3.5">
        <div class="relative rounded-xl overflow-hidden bg-slate-900 aspect-[16/10]">
          <img id="readyMainImage" src="{{ $fotoUtama }}" alt="{{ $judulProduk }}" class="w-full h-full object-cover transition duration-300" />
          <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#04786B]/95 text-white text-[11px] font-bold shadow-sm">
            <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
            Unit Tersedia Siap Kirim — Teruji Kalibrasi Lab Otomasi PNJ
          </span>
        </div>

        <!-- 4 Thumbnails -->
        <div class="grid grid-cols-4 gap-2.5 sm:gap-3">
          @php
            $readyThumbs = [
              ['label' => 'Unit Trainer', 'img' => $fotoUtama],
              ['label' => 'Modul Gateway', 'img' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=900&q=80'],
              ['label' => 'Kabel & Sensor', 'img' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=900&q=80'],
              ['label' => 'Sertifikat & Buku', 'img' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=900&q=80'],
            ];
          @endphp

          @foreach ($readyThumbs as $idx => $thumb)
            <button type="button" onclick="changeReadyThumb('{{ $thumb['img'] }}', this)"
                    class="ready-thumb group rounded-xl overflow-hidden border-2 {{ $idx === 0 ? 'border-[#04786B]' : 'border-transparent opacity-75 hover:opacity-100' }} bg-[#FAF6F2] text-left transition">
              <div class="h-14 sm:h-16 overflow-hidden">
                <img src="{{ $thumb['img'] }}" alt="{{ $thumb['label'] }}" class="w-full h-full object-cover" />
              </div>
              <div class="px-2 py-1 text-[10px] font-bold text-center text-slate-700 truncate bg-white">
                {{ $thumb['label'] }}
              </div>
            </button>
          @endforeach
        </div>
      </div>

      <!-- Video Demo YouTube Card (dari media_inovasi) -->
      <div class="bg-white rounded-2xl p-4 sm:p-5 border border-[#F0E2D6] shadow-2xs space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
              <i data-lucide="youtube" class="w-4 h-4"></i>
            </span>
            <div>
              <h3 class="text-sm font-extrabold text-slate-900 leading-tight">Video Demo &amp; Profil Produk</h3>
              <p class="text-[11px] text-slate-500">Demonstrasi penggunaan unit langsung dari laboratorium Politeknik Negeri Jakarta</p>
            </div>
          </div>
          <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $hasDbVideo ? 'bg-[#E6F4F1] text-[#04786B]' : 'bg-[#FAF4EE] text-slate-500' }}">
            {{ $hasDbVideo ? 'Video Resmi Produk' : 'Contoh Pratinjau YouTube' }}
          </span>
        </div>

        <div class="relative rounded-xl overflow-hidden bg-slate-900 aspect-video border border-slate-200/80 shadow-xs">
          <iframe
            src="{{ $youtubeEmbedUrl }}"
            title="Video Demo {{ $judulProduk }}"
            class="w-full h-full"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen
            loading="lazy">
          </iframe>
        </div>
      </div>

      <!-- Detail Information Tabs Card -->
      <div class="bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
        <!-- Tab Headers -->
        <div class="px-4 sm:px-6 pt-4 border-b border-slate-100 flex flex-wrap gap-1.5 bg-[#FCF9F6]">
          <button type="button" onclick="switchReadyTab('deskripsi', this)"
                  class="ready-tab px-3.5 py-2.5 rounded-t-xl text-xs font-bold bg-[#04786B] text-white transition">
            Deskripsi & Fitur Utama
          </button>
          <button type="button" onclick="switchReadyTab('spesifikasi', this)"
                  class="ready-tab px-3.5 py-2.5 rounded-t-xl text-xs font-semibold text-slate-600 hover:bg-[#F3E6DA] transition">
            Spesifikasi Teknis
          </button>
          <button type="button" onclick="switchReadyTab('paket', this)"
                  class="ready-tab px-3.5 py-2.5 rounded-t-xl text-xs font-semibold text-slate-600 hover:bg-[#F3E6DA] transition">
            Isi Paket & Kelengkapan
          </button>
          <button type="button" onclick="switchReadyTab('ulasan', this)"
                  class="ready-tab px-3.5 py-2.5 rounded-t-xl text-xs font-semibold text-slate-600 hover:bg-[#F3E6DA] transition">
            Ulasan Institusi (38)
          </button>
          <button type="button" onclick="switchReadyTab('dokumen', this)"
                  class="ready-tab px-3.5 py-2.5 rounded-t-xl text-xs font-semibold text-slate-600 hover:bg-[#F3E6DA] transition">
            Panduan & Dokumen
          </button>
        </div>

        <!-- Tab 1: Deskripsi & Fitur Utama -->
        <div id="rtab-deskripsi" class="ready-panel p-5 sm:p-7 space-y-6">
          <div class="space-y-2.5">
            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">
              Solusi Praktikum Otomasi Siap Pakai Tanpa Waktu Tunggu
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
              {{ $hasBackendModel && !empty($inovasi->deskripsi) ? $inovasi->deskripsi : 'Modul Trainer PLC & IoT Terintegrasi Generasi ke-4 merupakan karya terapan dosen dan teknisi Laboratorium Manufaktur Cerdas & Otomasi Politeknik Negeri Jakarta. Dirancang untuk menjembatani kesenjangan kurikulum vokasi terhadap kebutuhan nyata Smart Factory di industri manufaktur Jabodetabek.' }}
            </p>
          </div>

          <!-- 3 Highlight Metric Cards -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
            <div class="p-4 rounded-xl bg-[#FCF9F6] border border-[#EFE0D3] space-y-1">
              <div class="text-2xl font-extrabold text-[#04786B]">16</div>
              <div class="text-xs font-bold text-slate-900">Modul Praktikum Terstruktur</div>
              <p class="text-[11px] text-slate-500 leading-relaxed">
                Dari ladder logic dasar hingga cloud telemetry MQTT & SCADA.
              </p>
            </div>

            <div class="p-4 rounded-xl bg-[#FCF9F6] border border-[#EFE0D3] space-y-1">
              <div class="text-2xl font-extrabold text-[#04786B]">0%</div>
              <div class="text-xs font-bold text-slate-900">Masa Tunggu Inden</div>
              <p class="text-[11px] text-slate-500 leading-relaxed">
                Unit fisik tersedia di rak penyimpanan siap kirim 1–2 hari kerja.
              </p>
            </div>

            <div class="p-4 rounded-xl bg-[#FCF9F6] border border-[#EFE0D3] space-y-1">
              <div class="text-2xl font-extrabold text-[#8C5828]">24/7</div>
              <div class="text-xs font-bold text-slate-900">Dukungan Lab PNJ</div>
              <p class="text-[11px] text-slate-500 leading-relaxed">
                Konsultasi teknis daring langsung dengan teknisi perekayasa.
              </p>
            </div>
          </div>
        </div>

        <!-- Tab 2: Spesifikasi Teknis -->
        <div id="rtab-spesifikasi" class="ready-panel hidden p-5 sm:p-7 space-y-3 text-xs">
          <h3 class="text-sm font-bold text-slate-900">Spesifikasi Perangkat Keras & Komunikasi</h3>
          <div class="divide-y divide-slate-100 border border-slate-100 rounded-xl overflow-hidden">
            <div class="grid grid-cols-3 p-3 bg-[#FCF9F6]"><span class="text-slate-500">Controller Utama</span><span class="col-span-2 font-semibold text-slate-800">Industrial PLC 16 Digital I/O + 4 Analog Input (0–10V / 4–20mA)</span></div>
            <div class="grid grid-cols-3 p-3"><span class="text-slate-500">Antarmuka HMI</span><span class="col-span-2 font-semibold text-slate-800">Layar Sentuh Kapasitif 7 Inci TFT Color (Modbus RTU/TCP)</span></div>
            <div class="grid grid-cols-3 p-3 bg-[#FCF9F6]"><span class="text-slate-500">Modul IoT Gateway</span><span class="col-span-2 font-semibold text-slate-800">ESP32-S3 Industrial Edge Gateway (WiFi, Ethernet, MQTT, Node-RED)</span></div>
            <div class="grid grid-cols-3 p-3"><span class="text-slate-500">Catu Daya & Proteksi</span><span class="col-span-2 font-semibold text-slate-800">220V AC ke 24V DC 5A terisolasi, dilengkapi MCB & Emergency Stop</span></div>
          </div>
        </div>

        <!-- Tab 3: Isi Paket -->
        <div id="rtab-paket" class="ready-panel hidden p-5 sm:p-7 space-y-3 text-xs text-slate-600">
          <h3 class="text-sm font-bold text-slate-900">Kelengkapan dalam Setiap Pengiriman Unit</h3>
          <ul class="space-y-2">
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#04786B]"></i>1 Unit Panel Trainer PLC & IoT Modular berbahan akrilik & aluminium extrusion</li>
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#04786B]"></i>1 Set Kabel Banana Plug 4mm (20 pcs) + Kabel Programming USB & Ethernet</li>
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#04786B]"></i>Buku Modul Jobsheet Praktikum Vokasi (16 Bab) + Lisensi Dashboard Cloud</li>
            <li class="flex items-center gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#04786B]"></i>Sertifikat Kalibrasi & Lolos Uji QC Laboratorium Otomasi PNJ</li>
          </ul>
        </div>

        <!-- Tab 4: Ulasan -->
        <div id="rtab-ulasan" class="ready-panel hidden p-5 sm:p-7 space-y-4 text-xs">
          <div class="p-4 rounded-xl bg-[#FCF9F6] border border-[#EFE0D3] space-y-1.5">
            <div class="flex items-center justify-between">
              <span class="font-bold text-slate-900">SMK Negeri 1 Cikarang Selatan</span>
              <span class="text-amber-500 font-bold">★ 5.0</span>
            </div>
            <p class="text-slate-600 leading-relaxed">
              “Pengadaan 4 unit langsung siap pakai untuk laboratorium Teknik Otomasi Industri. Modul jobsheet-nya sangat membantu guru dan siswa.”
            </p>
          </div>
          <div class="p-4 rounded-xl bg-[#FCF9F6] border border-[#EFE0D3] space-y-1.5">
            <div class="flex items-center justify-between">
              <span class="font-bold text-slate-900">PT Dharma Polimetal Tbk (Training Center)</span>
              <span class="text-amber-500 font-bold">★ 4.9</span>
            </div>
            <p class="text-slate-600 leading-relaxed">
              “Digunakan untuk upskilling teknisi maintenance lini produksi. Integrasi MQTT ke dashboard berjalan stabil.”
            </p>
          </div>
        </div>

        <!-- Tab 5: Dokumen -->
        <div id="rtab-dokumen" class="ready-panel hidden p-5 sm:p-7 space-y-3 text-xs">
          <h3 class="text-sm font-bold text-slate-900">Dokumen Pendukung & Legalitas BLU</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <button type="button" onclick="alert('Mengunduh Datasheet Modul Trainer PLC & IoT (PDF)...')"
                    class="flex items-center justify-between p-3.5 rounded-xl bg-[#FAF6F2] hover:bg-[#F2E5D8] border border-[#E7D4C5] font-semibold text-slate-800 transition">
              <span>Datasheet Teknis & Wiring Diagram</span>
              <i data-lucide="download" class="w-4 h-4 text-[#04786B]"></i>
            </button>
            <button type="button" onclick="alert('Mengunduh Salinan SK Tarif BLU PNJ (PDF)...')"
                    class="flex items-center justify-between p-3.5 rounded-xl bg-[#FAF6F2] hover:bg-[#F2E5D8] border border-[#E7D4C5] font-semibold text-slate-800 transition">
              <span>SK Tarif Resmi Direktur PNJ</span>
              <i data-lucide="download" class="w-4 h-4 text-[#04786B]"></i>
            </button>
          </div>
        </div>
      </div>

    </div>

    <!-- RIGHT COLUMN: PURCHASE CARD (4 Cols) -->
    <div class="lg:col-span-4 space-y-4">
      <div class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs sticky top-20 space-y-5">

        <!-- Price Header -->
        <div class="space-y-1">
          <div class="flex items-center justify-between">
            <span class="text-[11px] font-semibold text-slate-500">Harga Jual Resmi BLU</span>
            <span class="px-2 py-0.5 rounded bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">Termasuk PPN</span>
          </div>
          <div class="flex items-baseline gap-1.5">
            <span id="readyUnitPriceDisplay" class="text-2xl sm:text-3xl font-extrabold text-[#04786B]">
              Rp {{ number_format($hargaBase, 0, ',', '.') }}
            </span>
            <span class="text-xs text-slate-400">/ unit</span>
          </div>
          <p class="text-[11px] text-slate-400">Bebas PPh untuk Instansi Pendidikan • Faktur Pajak Resmi Pemerintah</p>
        </div>

        <!-- Ready Stock Info Box -->
        <div class="p-3.5 rounded-xl bg-[#EEF8F5] border border-[#CDE7DF] flex items-start gap-2.5">
          <i data-lucide="package-check" class="w-4 h-4 text-[#04786B] shrink-0 mt-0.5"></i>
          <div class="text-[11px] leading-relaxed">
            <div class="font-bold text-[#04786B]">Siap Kirim: {{ $stokUnit }} Unit Tersedia</div>
            <p class="text-slate-600 mt-0.5">
              Unit fisik tersimpan di Laboratorium Otomasi Industri PNJ. Estimasi kirim 1–2 Hari Kerja setelah konfirmasi pembayaran.
            </p>
          </div>
        </div>

        <!-- Varian Selector -->
        <div class="space-y-2.5">
          <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-slate-800">Pilih Varian Unit</span>
            <span class="text-[11px] font-semibold text-[#04786B]">Bandingkan</span>
          </div>

          <label onclick="selectReadyVariant({{ $hargaBase }}, this)"
                 class="ready-variant-card block cursor-pointer p-3.5 rounded-xl border-2 border-[#04786B] bg-[#F7FCFA] transition">
            <div class="flex items-start gap-2.5">
              <input type="radio" name="ready_variant" checked class="mt-0.5 text-[#04786B] focus:ring-[#04786B]" />
              <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-2">
                  <span class="text-xs font-bold text-slate-900">Varian A: Standar Laboratorium</span>
                  <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[10px] font-bold shrink-0">Ready 5 Unit</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                  PLC Out 16 I/O + HMI 7" + IoT Gateway WiFi + Modul Praktikum PNJ
                </p>
                <div class="text-xs font-extrabold text-[#04786B] mt-1.5">
                  Rp {{ number_format($hargaBase, 0, ',', '.') }}
                </div>
              </div>
            </div>
          </label>

          <label onclick="selectReadyVariant({{ $hargaBase + 4400000 }}, this)"
                 class="ready-variant-card block cursor-pointer p-3.5 rounded-xl border border-[#EFE0D3] bg-[#FCF9F6] hover:border-[#04786B]/50 transition">
            <div class="flex items-start gap-2.5">
              <input type="radio" name="ready_variant" class="mt-0.5 text-[#04786B] focus:ring-[#04786B]" />
              <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-2">
                  <span class="text-xs font-bold text-slate-900">Varian B: Paket Lengkap + Sensor Industri</span>
                  <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px] font-bold shrink-0">Ready 3 Unit</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                  Semua Varian A + Tambahan Sensor Optoelektronik, Thermocouple Transmitter & Koper Hardcase Flight
                </p>
                <div class="text-xs font-extrabold text-slate-900 mt-1.5">
                  Rp {{ number_format($hargaBase + 4400000, 0, ',', '.') }}
                </div>
              </div>
            </div>
          </label>
        </div>

        <!-- Quantity & Subtotal -->
        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
          <div>
            <span class="text-[10px] font-bold uppercase text-slate-400 block mb-1">Jumlah Pembelian</span>
            <div class="inline-flex items-center rounded-xl border border-slate-200 bg-[#FAF6F2]">
              <button type="button" onclick="updateReadyQty(-1)" class="w-8 h-8 font-bold text-slate-700 hover:text-[#04786B]">-</button>
              <span id="readyQtyVal" class="w-9 text-center text-xs font-extrabold text-slate-900">1</span>
              <button type="button" onclick="updateReadyQty(1)" class="w-8 h-8 font-bold text-slate-700 hover:text-[#04786B]">+</button>
            </div>
          </div>

          <div class="text-right">
            <span class="text-[10px] text-slate-400 block">Total Sementara</span>
            <span id="readyTotalDisplay" class="text-base sm:text-lg font-extrabold text-slate-900">
              Rp {{ number_format($hargaBase, 0, ',', '.') }}
            </span>
          </div>
        </div>

        <!-- CTA Buttons -->
        <div class="space-y-2.5">
          <a href="{{ url('/checkout') }}"
             class="w-full py-3 px-4 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-sm transition">
            <i data-lucide="zap" class="w-4 h-4"></i>
            <span>Beli Langsung Sekarang</span>
          </a>

          <button type="button" onclick="addReadyToCart()"
                  class="w-full py-2.5 px-4 rounded-xl bg-white hover:bg-[#FAF6F2] text-[#04786B] border border-[#04786B] font-bold text-xs flex items-center justify-center gap-2 transition">
            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
            <span>Tambah ke Keranjang Belanja</span>
          </button>
        </div>

        <!-- Guarantee Checklist -->
        <div class="pt-3 border-t border-slate-100 space-y-2 text-[11px] text-slate-600">
          <div class="flex items-start gap-2">
            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#04786B] shrink-0 mt-0.5"></i>
            <span>Unit telah melalui uji QC dan siap dijemput/dikirim</span>
          </div>
          <div class="flex items-start gap-2">
            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#04786B] shrink-0 mt-0.5"></i>
            <span>Penerbitan e-Faktur Pajak, kwitansi resmi, & BAST pemerintah</span>
          </div>
          <div class="flex items-start gap-2">
            <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-[#04786B] shrink-0 mt-0.5"></i>
            <span>Asuransi pengiriman nasional dengan peti pelindung kayu</span>
          </div>
        </div>
      </div>

      <!-- Institutional Inquiry Mini Card -->
      <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] shadow-2xs space-y-2.5">
        <div class="flex items-center gap-2 text-xs font-bold text-slate-900">
          <i data-lucide="building-2" class="w-4 h-4 text-[#04786B]"></i>
          <span>Pengadaan Institusi / Perusahaan</span>
        </div>
        <a href="https://wa.me/62217270036" target="_blank"
           class="w-full py-2.5 px-3 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-bold flex items-center justify-center gap-2 transition">
          <i data-lucide="message-circle" class="w-4 h-4"></i>
          <span>WhatsApp / Email Sentra Bisnis</span>
        </a>
      </div>
    </div>

  </div>

  <!-- RELATED READY-STOCK PRODUCTS -->
  <section class="pt-6 border-t border-[#EAD9CA] space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <span class="text-[10px] font-bold tracking-widest text-[#04786B] uppercase">Ketersediaan Gudang Lab PNJ</span>
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">Produk Inovasi Siap Kirim Lainnya</h2>
      </div>
      <a href="{{ url('/katalog') }}" class="text-xs font-bold text-[#04786B] hover:underline">
        Lihat Semua Stok Tersedia →
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      @php
        $relatedReady = [
          [
            'lab' => 'Lab Pneumatik & Hidrolik',
            'judul' => 'Trainer Elektro-Pneumatik Standar',
            'harga' => 'Rp 14.200.000',
            'img' => 'https://images.unsplash.com/photo-1581092334651-ddf26d9a09d0?auto=format&fit=crop&w=700&q=80',
          ],
          [
            'lab' => 'Lab Konversi Energi',
            'judul' => 'Inverter Motor & Energy Metering Trainer',
            'harga' => 'Rp 12.850.000',
            'img' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=700&q=80',
          ],
          [
            'lab' => 'Lab Metrologi Industri',
            'judul' => 'Paket Standar Kalibrasi Geometris',
            'harga' => 'Rp 9.400.000',
            'img' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=700&q=80',
          ],
        ];
      @endphp

      @foreach ($relatedReady as $rel)
        <article class="bg-white rounded-2xl overflow-hidden border border-[#F0E2D6] shadow-2xs hover:shadow-md transition flex flex-col">
          <div class="relative h-40 bg-slate-200">
            <img src="{{ $rel['img'] }}" alt="{{ $rel['judul'] }}" class="w-full h-full object-cover" />
            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-md bg-[#04786B] text-white text-[10px] font-bold">
              Ready Stock
            </span>
          </div>
          <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
            <div>
              <div class="text-[11px] text-slate-400 font-medium">{{ $rel['lab'] }}</div>
              <h3 class="text-sm font-bold text-slate-900 mt-0.5">{{ $rel['judul'] }}</h3>
              <div class="text-sm font-extrabold text-[#04786B] mt-1.5">{{ $rel['harga'] }}</div>
            </div>
            <a href="{{ url('/detail-produk') }}"
               class="w-full py-2 rounded-xl bg-[#FAF4EE] hover:bg-[#04786B] text-[#04786B] hover:text-white text-xs font-bold text-center transition">
              Lihat Unit Siap Beli
            </a>
          </div>
        </article>
      @endforeach
    </div>
  </section>

</div>
@endsection

@push('scripts')
<script>
  let readyUnitPrice = {{ $hargaBase }};
  let readyQty = 1;
  const maxReadyStock = {{ $stokUnit }};

  function formatIdr(val) {
    return 'Rp ' + val.toLocaleString('id-ID');
  }

  function changeReadyThumb(src, btn) {
    document.getElementById('readyMainImage').src = src;
    document.querySelectorAll('.ready-thumb').forEach(el => {
      el.classList.remove('border-[#04786B]');
      el.classList.add('border-transparent', 'opacity-75');
    });
    btn.classList.remove('border-transparent', 'opacity-75');
    btn.classList.add('border-[#04786B]');
  }

  function switchReadyTab(tabKey, btn) {
    document.querySelectorAll('.ready-tab').forEach(el => {
      el.className = 'ready-tab px-3.5 py-2.5 rounded-t-xl text-xs font-semibold text-slate-600 hover:bg-[#F3E6DA] transition';
    });
    btn.className = 'ready-tab px-3.5 py-2.5 rounded-t-xl text-xs font-bold bg-[#04786B] text-white transition';

    document.querySelectorAll('.ready-panel').forEach(panel => panel.classList.add('hidden'));
    document.getElementById('rtab-' + tabKey).classList.remove('hidden');
  }

  function selectReadyVariant(price, card) {
    readyUnitPrice = price;
    document.querySelectorAll('.ready-variant-card').forEach(el => {
      el.className = 'ready-variant-card block cursor-pointer p-3.5 rounded-xl border border-[#EFE0D3] bg-[#FCF9F6] hover:border-[#04786B]/50 transition';
    });
    card.className = 'ready-variant-card block cursor-pointer p-3.5 rounded-xl border-2 border-[#04786B] bg-[#F7FCFA] transition';
    recalcReadyTotal();
  }

  function updateReadyQty(delta) {
    readyQty = Math.min(maxReadyStock, Math.max(1, readyQty + delta));
    document.getElementById('readyQtyVal').textContent = readyQty;
    recalcReadyTotal();
  }

  function recalcReadyTotal() {
    document.getElementById('readyUnitPriceDisplay').textContent = formatIdr(readyUnitPrice);
    document.getElementById('readyTotalDisplay').textContent = formatIdr(readyUnitPrice * readyQty);
  }

  function addReadyToCart() {
    const badge = document.getElementById('navCartCount');
    if (badge) {
      badge.textContent = Number(badge.textContent || 0) + readyQty;
    }
    alert('Berhasil menambahkan ' + readyQty + ' unit ke Keranjang Belanja PNJ Prime!');
  }
</script>
@endpush