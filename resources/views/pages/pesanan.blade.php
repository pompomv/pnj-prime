@extends('layouts.app')

@section('title', 'Dasbor Profil dan Riwayat Pesanan - PNJ Prime')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 space-y-6">

  <!-- Top Breadcrumb & Status -->
  <div class="flex flex-wrap items-center justify-between gap-3">
    <nav class="flex items-center gap-1.5 text-[11px] text-slate-400">
      <a href="{{ url('/beranda') }}" class="hover:text-[#04786B]">Beranda</a>
      <span>></span>
      <span>Dasbor</span>
      <span>></span>
      <span class="text-slate-700 font-semibold">Riwayat Pesanan</span>
    </nav>

    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-[#E7D4C5] text-[11px] font-semibold text-slate-700">
      <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
      Akun Terverifikasi BLU
    </span>
  </div>

  <!-- 2-COLUMN DASHBOARD GRID -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- LEFT SIDEBAR (3 Cols) -->
    <aside class="lg:col-span-3 space-y-4">

      <!-- Profile Summary Card -->
      <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs text-center space-y-3">
        <div class="relative w-16 h-16 mx-auto">
          <div class="w-16 h-16 rounded-full bg-[#04786B] text-white text-lg font-extrabold flex items-center justify-center shadow-xs">
            {{ strtoupper(substr(Auth::user()->name ?? 'BS', 0, 2)) }}
          </div>
          <span class="absolute bottom-0 right-0 w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center ring-2 ring-white">
            <i data-lucide="check" class="w-3 h-3"></i>
          </span>
        </div>

        <div>
          <h2 class="text-sm font-extrabold text-slate-900">{{ Auth::user()->name ?? 'Budi Santoso' }}</h2>
          <p class="text-[11px] text-slate-500 mt-0.5">PT Rekayasa Presisi Nusantara</p>
        </div>

        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">
          <i data-lucide="shield-check" class="w-3 h-3"></i>
          Mitra Industri Terverifikasi
        </span>

        <div class="pt-3 border-t border-slate-100 text-left space-y-1.5 text-[11px]">
          <div class="flex justify-between gap-2">
            <span class="text-slate-400">ID Mitra</span>
            <span class="font-mono font-semibold text-slate-700">MTR-2026-041</span>
          </div>
          <div class="flex justify-between gap-2">
            <span class="text-slate-400">NPWP</span>
            <span class="font-mono font-semibold text-slate-700">01.234.567.8-012</span>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="bg-white rounded-2xl p-2.5 border border-[#F0E2D6] shadow-2xs space-y-1 text-xs font-semibold">
        <a href="#" onclick="alert('Tab Profil Saya aktif pada versi lengkap.')"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-[#FAF4EE] hover:text-[#04786B] transition">
          <i data-lucide="user" class="w-4 h-4"></i>
          <span>Profil Saya</span>
        </a>

        <a href="{{ url('/profil-pesanan') }}"
           class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#E6F4F1] text-[#04786B] font-bold">
          <span class="flex items-center gap-2.5">
            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
            <span>Pesanan Saya</span>
          </span>
          <span class="px-2 py-0.5 rounded-full bg-[#04786B] text-white text-[10px]">4</span>
        </a>

        <a href="{{ url('/katalog?kategori=lab') }}"
           class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-[#FAF4EE] hover:text-[#04786B] transition">
          <span class="flex items-center gap-2.5">
            <i data-lucide="flask-conical" class="w-4 h-4"></i>
            <span>Layanan Lab & Kalibrasi</span>
          </span>
          <span class="px-2 py-0.5 rounded-full bg-[#FBECE0] text-[#8C5828] text-[10px] font-bold">1 Aktif</span>
        </a>

        <a href="#" onclick="alert('Membuka arsip Faktur Pajak & BAST.')"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-[#FAF4EE] hover:text-[#04786B] transition">
          <i data-lucide="file-text" class="w-4 h-4"></i>
          <span>Faktur Pajak & BAST</span>
        </a>

        <a href="#" onclick="alert('Membuka Pengaturan Akun.')"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-[#FAF4EE] hover:text-[#04786B] transition">
          <i data-lucide="settings" class="w-4 h-4"></i>
          <span>Pengaturan Akun</span>
        </a>

        <div class="pt-2 mt-2 border-t border-slate-100">
          <a href="{{ url('/login') }}"
             class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-rose-600 hover:bg-rose-50 transition">
            <i data-lucide="log-out" class="w-4 h-4"></i>
            <span>Keluar Akun</span>
          </a>
        </div>
      </nav>

      <!-- Help Mini Box -->
      <div class="rounded-2xl bg-[#EEF8F5] border border-[#CDE7DF] p-4 space-y-2.5">
        <div class="flex items-center gap-2 text-xs font-bold text-[#04786B]">
          <i data-lucide="headphones" class="w-4 h-4"></i>
          <span>Bantuan Layanan Mitra</span>
        </div>
        <p class="text-[11px] text-slate-600 leading-relaxed">
          Kendala pembayaran BLU atau penjadwalan uji laboratorium? Tim kami siap membantu.
        </p>
        <a href="{{ url('/bantuan') }}"
           class="inline-flex items-center justify-center w-full py-2 rounded-xl bg-white hover:bg-emerald-50 text-[#04786B] border border-[#CDE7DF] text-xs font-bold transition">
          Pusat Bantuan
        </a>
      </div>

    </aside>

    <!-- MAIN CONTENT (9 Cols) -->
    <div class="lg:col-span-9 space-y-5">

      <!-- Main Card -->
      <section class="bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
        <!-- Header -->
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Riwayat Pesanan Saya</h1>
            <p class="text-xs text-slate-500 mt-1">
              Pantau status transaksi produk inovasi, jadwal pengujian laboratorium, serta unduh dokumen BAST resmi.
            </p>
          </div>
          <a href="{{ url('/katalog') }}"
             class="inline-flex items-center gap-1.5 bg-[#04786B] hover:bg-[#036257] text-white font-semibold text-xs px-4 py-2.5 rounded-xl shadow-2xs transition shrink-0 self-start sm:self-auto">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Buat Pesanan Baru</span>
          </a>
        </div>

        <!-- Status Filter Tabs -->
        <div class="px-5 sm:px-6 py-3.5 bg-[#FCF9F6] border-b border-slate-100 flex flex-wrap items-center gap-2">
          <button type="button" onclick="filterOrders('all', this)"
                  class="order-tab px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#04786B] text-white transition">
            Semua Pesanan (4)
          </button>
          <button type="button" onclick="filterOrders('pending', this)"
                  class="order-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
            Menunggu Pembayaran (1)
          </button>
          <button type="button" onclick="filterOrders('proses', this)"
                  class="order-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
            Proses (1)
          </button>
          <button type="button" onclick="filterOrders('selesai', this)"
                  class="order-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition">
            Selesai (2)
          </button>
        </div>

        <!-- Orders Table -->
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                <th class="py-3.5 px-5">ID Pesanan & Deskripsi</th>
                <th class="py-3.5 px-4">Tanggal</th>
                <th class="py-3.5 px-4">Total Harga</th>
                <th class="py-3.5 px-4">Status</th>
                <th class="py-3.5 px-5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">

              <!-- Row 1 -->
              <tr data-status="pending" class="order-row hover:bg-[#FCF9F6] transition">
                <td class="py-4 px-5">
                  <div class="text-[11px] font-mono font-bold text-[#04786B]">#PNJ-2026-0891</div>
                  <div class="font-bold text-slate-900 mt-0.5">Sistem IoT Monitoring Getaran Mesin CNC</div>
                  <div class="text-[11px] text-slate-400 mt-0.5">Unit Hardware + Lisensi Dashboard Cloud 1 Tahun</div>
                </td>
                <td class="py-4 px-4 text-slate-600 whitespace-nowrap">24 Nov 2026</td>
                <td class="py-4 px-4 font-extrabold text-slate-900 whitespace-nowrap">Rp 14.430.000</td>
                <td class="py-4 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    Menunggu Pembayaran
                  </span>
                </td>
                <td class="py-4 px-5 text-right whitespace-nowrap">
                  <a href="{{ url('/checkout') }}"
                     class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#04786B] hover:bg-[#036257] text-white text-[11px] font-semibold transition">
                    <i data-lucide="upload" class="w-3 h-3"></i>
                    <span>Unggah Bukti Bayar</span>
                  </a>
                </td>
              </tr>

              <!-- Row 2 -->
              <tr data-status="proses" class="order-row hover:bg-[#FCF9F6] transition">
                <td class="py-4 px-5">
                  <div class="text-[11px] font-mono font-bold text-[#04786B]">#PNJ-2026-0845</div>
                  <div class="font-bold text-slate-900 mt-0.5">Uji Kalibrasi Presisi Dimensi & Torsi</div>
                  <div class="text-[11px] text-slate-400 mt-0.5">Lab Kalibrasi Presisi • 2 Alat Terjadwal</div>
                </td>
                <td class="py-4 px-4 text-slate-600 whitespace-nowrap">18 Nov 2026</td>
                <td class="py-4 px-4 font-extrabold text-slate-900 whitespace-nowrap">Rp 3.108.000</td>
                <td class="py-4 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[11px] font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#04786B]"></span>
                    Proses Uji Lab
                  </span>
                </td>
                <td class="py-4 px-5 text-right whitespace-nowrap">
                  <button type="button" onclick="alert('Mengunduh e-Faktur Pajak #PNJ-2026-0845 (PDF)')"
                          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[11px] font-semibold transition">
                    <i data-lucide="file-text" class="w-3 h-3 text-[#04786B]"></i>
                    <span>Lihat E-Faktur</span>
                  </button>
                </td>
              </tr>

              <!-- Row 3 -->
              <tr data-status="selesai" class="order-row hover:bg-[#FCF9F6] transition">
                <td class="py-4 px-5">
                  <div class="text-[11px] font-mono font-bold text-[#04786B]">#PNJ-2026-0790</div>
                  <div class="font-bold text-slate-900 mt-0.5">Solar Tracker Controller Dual-Axis</div>
                  <div class="text-[11px] text-slate-400 mt-0.5">Jurusan Teknik Elektro • Serah Terima Selesai</div>
                </td>
                <td class="py-4 px-4 text-slate-600 whitespace-nowrap">05 Nov 2026</td>
                <td class="py-4 px-4 font-extrabold text-slate-900 whitespace-nowrap">Rp 3.607.500</td>
                <td class="py-4 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Selesai
                  </span>
                </td>
                <td class="py-4 px-5 text-right whitespace-nowrap">
                  <button type="button" onclick="alert('Mengunduh Dokumen BAST #PNJ-2026-0790 (PDF)')"
                          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[11px] font-semibold transition">
                    <i data-lucide="download" class="w-3 h-3 text-[#04786B]"></i>
                    <span>Unduh BAST</span>
                  </button>
                </td>
              </tr>

              <!-- Row 4 -->
              <tr data-status="selesai" class="order-row hover:bg-[#FCF9F6] transition">
                <td class="py-4 px-5">
                  <div class="text-[11px] font-mono font-bold text-[#04786B]">#PNJ-2026-0612</div>
                  <div class="font-bold text-slate-900 mt-0.5">Kit PLC Modular Trainer Industri</div>
                  <div class="text-[11px] text-slate-400 mt-0.5">Paket Modul Praktikum Vokasi</div>
                </td>
                <td class="py-4 px-4 text-slate-600 whitespace-nowrap">12 Okt 2026</td>
                <td class="py-4 px-4 font-extrabold text-slate-900 whitespace-nowrap">Rp 13.320.000</td>
                <td class="py-4 px-4 whitespace-nowrap">
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Selesai
                  </span>
                </td>
                <td class="py-4 px-5 text-right whitespace-nowrap">
                  <button type="button" onclick="alert('Mengunduh Dokumen BAST #PNJ-2026-0612 (PDF)')"
                          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[11px] font-semibold transition">
                    <i data-lucide="download" class="w-3 h-3 text-[#04786B]"></i>
                    <span>Unduh BAST</span>
                  </button>
                </td>
              </tr>

            </tbody>
          </table>
        </div>

        <!-- Pagination Footer -->
        <div class="px-5 sm:px-6 py-3.5 bg-[#FCF9F6] border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-slate-500">
          <span>Menampilkan <strong id="orderVisibleText" class="text-slate-800">1–4</strong> dari <strong class="text-slate-800">4</strong> transaksi resmi</span>
          <div class="inline-flex items-center gap-1.5">
            <button type="button" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-400 cursor-not-allowed">Sebelumnya</button>
            <button type="button" class="w-7 h-7 rounded-lg bg-[#04786B] text-white font-bold">1</button>
            <button type="button" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-400 cursor-not-allowed">Selanjutnya</button>
          </div>
        </div>
      </section>

      <!-- Bottom Notice Banner -->
      <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
          <div class="w-9 h-9 rounded-xl bg-[#FBECE0] text-[#8C5828] flex items-center justify-center shrink-0">
            <i data-lucide="file-badge" class="w-4 h-4"></i>
          </div>
          <div>
            <h3 class="text-xs font-bold text-slate-900">Butuh Penerbitan Berita Acara Khusus?</h3>
            <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
              Untuk pengadaan skala institusi atau kebutuhan audit eksternal, tim UPA-RTPU siap menerbitkan salinan BAST & faktur pajak terlegalisir.
            </p>
          </div>
        </div>
        <a href="{{ url('/bantuan') }}"
           class="px-4 py-2 rounded-xl bg-[#FAF4EE] hover:bg-[#F2E4D7] text-[#8C5828] text-xs font-bold shrink-0 text-center transition">
          Ajukan Dokumen Resmi
        </a>
      </div>

    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function filterOrders(status, btn) {
    document.querySelectorAll('.order-tab').forEach(el => {
      el.className = 'order-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition';
    });
    btn.className = 'order-tab px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#04786B] text-white transition';

    let visible = 0;
    document.querySelectorAll('.order-row').forEach(row => {
      const match = status === 'all' || row.dataset.status === status;
      row.style.display = match ? '' : 'none';
      if (match) visible++;
    });
    document.getElementById('orderVisibleText').textContent = visible > 0 ? `1–${visible}` : '0';
  }
</script>
@endpush