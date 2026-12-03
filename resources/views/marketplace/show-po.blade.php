@extends('layouts.app')

@section('title', 'Detail Produk & Layanan (PO, Sewa & Kerjasama) - PNJ Prime')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-7">

  <!-- Top Breadcrumb & Quick Switch -->
  <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[#EAD9CA]">
    <nav class="flex items-center gap-1.5 text-[11px] text-slate-500">
      <a href="{{ url('/beranda') }}" class="hover:text-[#04786B]">Beranda</a>
      <span>></span>
      <a href="{{ url('/katalog') }}" class="hover:text-[#04786B]">Katalog Produk</a>
      <span>></span>
      <span class="text-[#04786B] font-bold">Layanan Sewa & PO</span>
    </nav>

    <div class="flex items-center gap-2 text-[11px]">
      <span class="text-slate-400">Lihat produk unit siap kirim:</span>
      <a href="{{ url('/detail-produk') }}" class="font-bold text-[#04786B] hover:underline">
        Modul Trainer PLC (Ready Stock) →
      </a>
    </div>
  </div>

  <!-- MAIN 2-COLUMN GRID -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

    <!-- LEFT COLUMN: VISUAL, PENELITI, & SKEMA PENGADAAN BLU (7 Cols) -->
    <div class="lg:col-span-7 space-y-6">

      <!-- Main Prototype Gallery -->
      <div class="bg-white rounded-2xl p-4 sm:p-5 border border-[#F0E2D6] shadow-2xs space-y-3.5">
        <div class="relative rounded-xl overflow-hidden bg-slate-900 aspect-[16/10]">
          <img id="poMainImage"
               src="https://images.unsplash.com/photo-1565043589221-1a6fd9ae45c7?auto=format&fit=crop&w=1000&q=80"
               alt="Mesin CNC Router 3-Axis Presisi Tinggi"
               class="w-full h-full object-cover" />

          <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#04786B] text-white text-[11px] font-bold shadow-sm">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
            Tersedia untuk PO & Sewa
          </span>

          <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between">
            <span class="px-3 py-1 rounded-lg bg-slate-900/75 backdrop-blur text-white text-[11px] font-medium">
              Workshop Manufaktur Presisi Kampus Depok
            </span>
          </div>
        </div>

        <!-- 4 Thumbnails -->
        <div class="grid grid-cols-4 gap-2.5">
          @php
            $poThumbs = [
              ['label' => 'Tampak Depan', 'img' => 'https://images.unsplash.com/photo-1565043589221-1a6fd9ae45c7?auto=format&fit=crop&w=1000&q=80'],
              ['label' => 'Spindle & Axis', 'img' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1000&q=80'],
              ['label' => 'Panel IoT', 'img' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1000&q=80'],
              ['label' => 'Sertifikat Uji', 'img' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1000&q=80'],
            ];
          @endphp

          @foreach ($poThumbs as $idx => $thumb)
            <button type="button" onclick="changePoThumb('{{ $thumb['img'] }}', this)"
                    class="po-thumb rounded-xl overflow-hidden border-2 {{ $idx === 0 ? 'border-[#04786B]' : 'border-transparent opacity-75 hover:opacity-100' }} transition">
              <div class="h-14 overflow-hidden bg-slate-100">
                <img src="{{ $thumb['img'] }}" alt="{{ $thumb['label'] }}" class="w-full h-full object-cover" />
              </div>
              <div class="py-1 text-[10px] font-bold text-center text-slate-700 bg-white">{{ $thumb['label'] }}</div>
            </button>
          @endforeach
        </div>
      </div>

      <!-- Video Demo YouTube Card (dari media_inovasi) -->
      @php
        $poYoutubeEmbed = (isset($inovasi) && is_object($inovasi) && !empty($inovasi->youtube_embed_url))
            ? $inovasi->youtube_embed_url
            : 'https://www.youtube.com/embed/dQw4w9WgXcQ';
        $poHasDbVideo = isset($inovasi) && is_object($inovasi) && !empty($inovasi->youtube_embed_url);
      @endphp
      <div class="bg-white rounded-2xl p-4 sm:p-5 border border-[#F0E2D6] shadow-2xs space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
              <i data-lucide="youtube" class="w-4 h-4"></i>
            </span>
            <div>
              <h3 class="text-sm font-extrabold text-slate-900 leading-tight">Video Demo &amp; Uji Coba Layanan Lab</h3>
              <p class="text-[11px] text-slate-500">Cuplikan demonstrasi mesin dan prosedur pengujian di laboratorium PNJ</p>
            </div>
          </div>
          <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $poHasDbVideo ? 'bg-[#E6F4F1] text-[#04786B]' : 'bg-[#FAF4EE] text-slate-500' }}">
            {{ $poHasDbVideo ? 'Video Resmi Produk' : 'Contoh Pratinjau YouTube' }}
          </span>
        </div>

        <div class="relative rounded-xl overflow-hidden bg-slate-900 aspect-video border border-slate-200/80 shadow-xs">
          <iframe
            src="{{ $poYoutubeEmbed }}"
            title="Video Demo Layanan Lab PNJ Prime"
            class="w-full h-full"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen
            loading="lazy">
          </iframe>
        </div>
      </div>

      <!-- Kepala Lab / Peneliti Utama Card -->
      <div class="bg-white rounded-2xl p-4 sm:p-5 border border-[#F0E2D6] shadow-2xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
          <div class="w-11 h-11 rounded-xl bg-[#04786B] text-white font-extrabold text-sm flex items-center justify-center shrink-0">
            AS
          </div>
          <div>
            <span class="text-[10px] font-bold tracking-wider uppercase text-[#04786B]">Kepala Lab / Peneliti Utama</span>
            <h2 class="text-sm font-extrabold text-slate-900">Dr. Arie Sudarsono, S.T., M.T.</h2>
            <p class="text-[11px] text-slate-500">Lab Manufaktur Cerdas & Otomasi - Jurusan Teknik Mesin PNJ</p>
          </div>
        </div>

        <div class="flex items-center gap-2 text-xs">
          <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 font-bold">
            ★ 4.9 <span class="font-normal text-slate-500">/ 5.0</span>
          </span>
          <span class="px-2.5 py-1 rounded-lg bg-[#FAF4EE] text-slate-700 font-semibold text-[11px]">
            24 Mitra Industri
          </span>
        </div>
      </div>

      <!-- PILIH SKEMA PENGADAAN ATAU LAYANAN BLU -->
      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-5">
        <div>
          <span class="text-[10px] font-bold tracking-widest text-[#04786B] uppercase">Skema Komersialisasi Terpadu</span>
          <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 mt-0.5">Pilih Skema Pengadaan atau Layanan BLU</h2>
          <p class="text-xs text-slate-500 mt-1">
            Disediakan berdasarkan Standar Biaya Masukan dan SK Tarif Resmi Direktur Politeknik Negeri Jakarta.
          </p>
        </div>

        <!-- 3 Scheme Tabs -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
          <button type="button" onclick="switchPoScheme('po', this)"
                  class="po-scheme-tab p-3 rounded-xl text-left bg-[#04786B] text-white transition">
            <div class="text-xs font-extrabold">Skema 1: Beli Putus</div>
            <div class="text-[10px] opacity-85 mt-0.5">(Purchase Order)</div>
          </button>

          <button type="button" onclick="switchPoScheme('sewa', this)"
                  class="po-scheme-tab p-3 rounded-xl text-left bg-[#FAF4EE] text-slate-700 hover:bg-[#F2E4D7] transition">
            <div class="text-xs font-extrabold">Skema 2: Sewa & Uji Lab</div>
            <div class="text-[10px] text-slate-500 mt-0.5">(Per Jam / Hari)</div>
          </button>

          <button type="button" onclick="switchPoScheme('lisensi', this)"
                  class="po-scheme-tab p-3 rounded-xl text-left bg-[#FAF4EE] text-slate-700 hover:bg-[#F2E4D7] transition">
            <div class="text-xs font-extrabold">Skema 3: Lisensi & Alih Teknologi</div>
            <div class="text-[10px] text-slate-500 mt-0.5">(B2B / Mitra)</div>
          </button>
        </div>

        <!-- Scheme Panel 1: Beli Putus PO -->
        <div id="scheme-po" class="po-scheme-panel p-5 rounded-2xl bg-[#FCF9F6] border border-[#EFE0D3] space-y-4">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
              <div class="text-[11px] font-semibold text-slate-500">Harga Paket Beli Putus (SK Direktur No. 084/PL3/2026)</div>
              <div class="flex items-baseline gap-1.5 mt-1">
                <span class="text-2xl sm:text-3xl font-extrabold text-[#04786B]">Rp 58.500.000</span>
                <span class="text-xs text-slate-500">/ unit lengkap</span>
              </div>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">
              Termasuk PPN & Kalibrasi Awal
            </span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-[#EFE0D3] text-xs text-slate-700">
            <div class="flex items-start gap-2">
              <i data-lucide="check-circle-2" class="w-4 h-4 text-[#04786B] shrink-0 mt-0.5"></i>
              <span>Pengerjaan 14–21 hari kerja oleh teknisi bersertifikat Lab PNJ</span>
            </div>
            <div class="flex items-start gap-2">
              <i data-lucide="check-circle-2" class="w-4 h-4 text-[#04786B] shrink-0 mt-0.5"></i>
              <span>Garansi resmi 12 bulan sparepart & elektrikal-struktur rangka</span>
            </div>
            <div class="flex items-start gap-2">
              <i data-lucide="check-circle-2" class="w-4 h-4 text-[#04786B] shrink-0 mt-0.5"></i>
              <span>Termasuk commissioning & pelatihan operator di lokasi pembeli (Jabodetabek)</span>
            </div>
            <div class="flex items-start gap-2">
              <i data-lucide="check-circle-2" class="w-4 h-4 text-[#04786B] shrink-0 mt-0.5"></i>
              <span>Penerbitan Faktur Pajak Pemerintah & Berita Acara (BAST)</span>
            </div>
          </div>
        </div>

        <!-- Scheme Panel 2: Sewa & Uji Lab -->
        <div id="scheme-sewa" class="po-scheme-panel hidden p-5 rounded-2xl bg-[#FCF9F6] border border-[#EFE0D3] space-y-4">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
              <div class="text-[11px] font-semibold text-slate-500">Tarif Layanan Pemanfaatan Fasilitas Mesin Lab PNJ</div>
              <div class="flex items-baseline gap-1.5 mt-1">
                <span class="text-2xl sm:text-3xl font-extrabold text-[#04786B]">Rp 1.750.000</span>
                <span class="text-xs text-slate-500">/ sesi (4 jam kerja)</span>
              </div>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#FBECE0] text-[#8C5828] text-[10px] font-bold">
              Didampingi Teknisi Lab
            </span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-[#EFE0D3] text-xs text-slate-700">
            <div class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#04786B] shrink-0 mt-0.5"></i><span>Pengerjaan prototipe presisi aluminium, akrilik, maupun PCB industri</span></div>
            <div class="flex items-start gap-2"><i data-lucide="check-circle-2" class="w-4 h-4 text-[#04786B] shrink-0 mt-0.5"></i><span>Akses telemetri log getaran spindle & akurasi dimensi</span></div>
          </div>
        </div>

        <!-- Scheme Panel 3: Lisensi & Alih Teknologi -->
        <div id="scheme-lisensi" class="po-scheme-panel hidden p-5 rounded-2xl bg-[#FCF9F6] border border-[#EFE0D3] space-y-4">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
              <div class="text-[11px] font-semibold text-slate-500">Skema Kemitraan Produksi Massal / Joint Development</div>
              <div class="flex items-baseline gap-1.5 mt-1">
                <span class="text-xl sm:text-2xl font-extrabold text-[#04786B]">Kontrak PKS & Royalti Paten</span>
              </div>
            </div>
            <span class="px-3 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">
              Fasilitasi UPA-RTPU
            </span>
          </div>
          <p class="text-xs text-slate-600 leading-relaxed pt-2 border-t border-[#EFE0D3]">
            Mencakup lisensi desain mekanik, firmware edge IoT, serta pendampingan alih teknologi bersama tim inventor Politeknik Negeri Jakarta melalui perjanjian kerja sama resmi.
          </p>
        </div>
      </section>

    </div>

    <!-- RIGHT COLUMN: ORDER / PO SIDEBAR (5 Cols) -->
    <div class="lg:col-span-5 space-y-4">
      <div class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs sticky top-20 space-y-5">

        <div class="space-y-2">
          <span class="px-2.5 py-0.5 rounded bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold uppercase tracking-wider">
            Katalog Resmi RTPU - BLU PNJ
          </span>
          <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-snug">
            Mesin CNC Router 3-Axis Presisi Tinggi Terintegrasi IoT Monitoring
          </h1>
          <p class="text-xs text-slate-500 leading-relaxed">
            Mesin perkakas otomatis standar industri dengan pemantauan vibrasi real-time berbasis internet of things untuk pabrikasi manufaktur berpresisi tinggi.
          </p>
        </div>

        <!-- Price Summary Box -->
        <div class="p-4 rounded-xl bg-[#FCF9F6] border border-[#EFE0D3] space-y-1.5">
          <div class="flex items-center justify-between text-[11px]">
            <span class="text-slate-500 font-medium">Harga Paket Pengadaan (SK Tarif PNJ)</span>
            <span class="text-[#04786B] font-bold">Info Kurs & Pajak</span>
          </div>
          <div class="flex items-baseline gap-1.5">
            <span id="poUnitPriceDisplay" class="text-2xl sm:text-3xl font-extrabold text-[#04786B]">Rp 58.500.000</span>
            <span class="text-xs text-slate-400">/ unit</span>
          </div>
          <div class="text-[11px] text-slate-500 pt-1 border-t border-[#EFE0D3]">
            Status: <strong class="text-slate-800">Pre-Order Terjadwal</strong> | Teruji Terakreditasi
          </div>
        </div>

        <!-- Variant Selector -->
        <div class="space-y-2">
          <div class="flex items-center justify-between text-xs">
            <span class="font-bold text-slate-800">Pilihan Varian Spesifikasi</span>
            <span class="text-[11px] text-[#04786B] font-semibold">Lihat Detail</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
            <button type="button" onclick="selectPoVariant(58500000, this)"
                    class="po-var-btn p-3 rounded-xl border-2 border-[#04786B] bg-[#F7FCFA] text-left transition">
              <div class="text-xs font-extrabold text-slate-900">Standar Industri</div>
              <div class="text-[10px] text-slate-500 mt-0.5">Spindle 2.2 kW + Controller</div>
              <div class="text-[11px] font-bold text-[#04786B] mt-1.5">Termasuk IoT</div>
            </button>

            <button type="button" onclick="selectPoVariant(73000000, this)"
                    class="po-var-btn p-3 rounded-xl border border-[#EFE0D3] bg-[#FCF9F6] hover:border-[#04786B]/50 text-left transition">
              <div class="text-xs font-extrabold text-slate-900">Heavy-Duty Industri</div>
              <div class="text-[10px] text-slate-500 mt-0.5">Spindle 4.5 kW + Vacuum</div>
              <div class="text-[11px] font-bold text-slate-700 mt-1.5">+ Rp 14.500.000</div>
            </button>
          </div>
        </div>

        <!-- Quantity & Lead Time -->
        <div class="flex items-center justify-between gap-3 pt-2 border-t border-slate-100">
          <div>
            <span class="text-[10px] font-bold uppercase text-slate-400 block mb-1">Jumlah Unit</span>
            <div class="inline-flex items-center rounded-xl border border-slate-200 bg-[#FAF6F2]">
              <button type="button" onclick="updatePoQty(-1)" class="w-8 h-8 font-bold text-slate-700 hover:text-[#04786B]">-</button>
              <span id="poQtyVal" class="w-9 text-center text-xs font-extrabold text-slate-900">1</span>
              <button type="button" onclick="updatePoQty(1)" class="w-8 h-8 font-bold text-slate-700 hover:text-[#04786B]">+</button>
            </div>
          </div>

          <div class="text-right">
            <span class="text-[11px] font-bold text-slate-700 block">Stok: PO 21 Hari Kerja Depok</span>
            <span id="poTotalDisplay" class="text-sm font-extrabold text-[#04786B]">Total: Rp 58.500.000</span>
          </div>
        </div>

        <!-- Primary & Secondary CTAs -->
        <div class="space-y-2.5">
          <a href="{{ url('/checkout') }}"
             class="w-full py-3.5 px-4 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-sm transition">
            <i data-lucide="file-check-2" class="w-4 h-4"></i>
            <span>Pesan Sekarang (PO / Beli Langsung)</span>
          </a>

          <button type="button" onclick="document.getElementById('demoModal').classList.remove('hidden')"
                  class="w-full py-3 px-4 rounded-xl bg-white hover:bg-[#FAF6F2] text-slate-800 border border-[#E7D4C5] font-bold text-xs flex items-center justify-center gap-2 transition">
            <i data-lucide="calendar-days" class="w-4 h-4 text-[#04786B]"></i>
            <span>Jadwalkan Kunjungan / Demo di Lab PNJ</span>
          </button>
        </div>

        <!-- Official BLU Trust Notes -->
        <div class="pt-3 border-t border-slate-100 space-y-1.5 text-[11px] text-slate-500">
          <div class="flex items-center gap-2">
            <i data-lucide="landmark" class="w-3.5 h-3.5 text-[#04786B]"></i>
            <span>Rekening Resmi BLU Bank Mandiri PNJ</span>
          </div>
          <div class="flex items-center gap-2">
            <i data-lucide="file-signature" class="w-3.5 h-3.5 text-[#04786B]"></i>
            <span>Penerbitan SPK & Kontrak Kerja Sama Resmi</span>
          </div>
        </div>
      </div>

      <!-- Mini Consultation Box -->
      <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] shadow-2xs flex items-center justify-between gap-3">
        <div>
          <div class="text-xs font-bold text-slate-900">Konsultasi Spesifikasi?</div>
          <div class="text-[11px] text-slate-500">Hubungi Tim Teknis Lab PNJ</div>
        </div>
        <a href="https://wa.me/62217270036" target="_blank"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#E6F4F1] hover:bg-[#04786B] text-[#04786B] hover:text-white text-xs font-bold transition shrink-0">
          <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
          <span>WhatsApp Lab</span>
        </a>
      </div>
    </div>

  </div>
</div>

<!-- Demo Lab Modal -->
<div id="demoModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
  <div class="bg-white rounded-2xl max-w-md w-full p-6 border border-[#F0E2D6] shadow-xl space-y-4">
    <div class="flex items-center justify-between">
      <span class="text-[10px] font-bold uppercase tracking-wider text-[#04786B]">Booking Kunjungan Workshop PNJ</span>
      <button type="button" onclick="document.getElementById('demoModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </div>
    <h3 class="text-base font-extrabold text-slate-900">Jadwalkan Demo Mesin CNC Router 3-Axis</h3>
    <div class="space-y-3 text-xs">
      <div>
        <label class="block font-semibold text-slate-700 mb-1">Nama Perusahaan / Instansi</label>
        <input type="text" placeholder="PT / Politeknik / SMK..." class="w-full px-3 py-2 bg-[#FAF6F2] border border-[#EFE0D3] rounded-xl" />
      </div>
      <div>
        <label class="block font-semibold text-slate-700 mb-1">Rencana Tanggal Kunjungan</label>
        <input type="date" class="w-full px-3 py-2 bg-[#FAF6F2] border border-[#EFE0D3] rounded-xl" />
      </div>
    </div>
    <button type="button"
            onclick="alert('Permintaan jadwal demo di Workshop Teknik Mesin PNJ Depok berhasil dikirim!'); document.getElementById('demoModal').classList.add('hidden');"
            class="w-full py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-bold">
      Kirim Permintaan Jadwal Demo
    </button>
  </div>
</div>
@endsection

@push('scripts')
<script>
  let poUnitPrice = 58500000;
  let poQty = 1;

  function formatIdrPo(val) {
    return 'Rp ' + val.toLocaleString('id-ID');
  }

  function changePoThumb(src, btn) {
    document.getElementById('poMainImage').src = src;
    document.querySelectorAll('.po-thumb').forEach(el => {
      el.classList.remove('border-[#04786B]');
      el.classList.add('border-transparent', 'opacity-75');
    });
    btn.classList.remove('border-transparent', 'opacity-75');
    btn.classList.add('border-[#04786B]');
  }

  function switchPoScheme(key, btn) {
    document.querySelectorAll('.po-scheme-tab').forEach(el => {
      el.className = 'po-scheme-tab p-3 rounded-xl text-left bg-[#FAF4EE] text-slate-700 hover:bg-[#F2E4D7] transition';
    });
    btn.className = 'po-scheme-tab p-3 rounded-xl text-left bg-[#04786B] text-white transition';

    document.querySelectorAll('.po-scheme-panel').forEach(p => p.classList.add('hidden'));
    document.getElementById('scheme-' + key).classList.remove('hidden');
  }

  function selectPoVariant(price, btn) {
    poUnitPrice = price;
    document.querySelectorAll('.po-var-btn').forEach(el => {
      el.className = 'po-var-btn p-3 rounded-xl border border-[#EFE0D3] bg-[#FCF9F6] hover:border-[#04786B]/50 text-left transition';
    });
    btn.className = 'po-var-btn p-3 rounded-xl border-2 border-[#04786B] bg-[#F7FCFA] text-left transition';
    recalcPoTotal();
  }

  function updatePoQty(delta) {
    poQty = Math.max(1, poQty + delta);
    document.getElementById('poQtyVal').textContent = poQty;
    recalcPoTotal();
  }

  function recalcPoTotal() {
    document.getElementById('poUnitPriceDisplay').textContent = formatIdrPo(poUnitPrice);
    document.getElementById('poTotalDisplay').textContent = 'Total: ' + formatIdrPo(poUnitPrice * poQty);
  }
</script>
@endpush