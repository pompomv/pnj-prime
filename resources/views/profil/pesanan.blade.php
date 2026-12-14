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
            BS
          </div>
          <span class="absolute bottom-0 right-0 w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center ring-2 ring-white">
            <i data-lucide="check" class="w-3 h-3"></i>
          </span>
        </div>

        <div>
          <h2 class="text-sm font-extrabold text-slate-900">Budi Santoso</h2>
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
      </nav>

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
             class="inline-flex items-center gap-1.5 bg-[#04786B] hover:bg-[#036257] text-white font-semibold text-xs px-4 py-2.5 rounded-xl shadow-2xs transition shrink-0">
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
                  <button type="button" onclick="alert('Mengunduh e-Faktur Pajak (PDF)')"
                          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[11px] font-semibold transition">
                    <i data-lucide="file-text" class="w-3 h-3 text-[#04786B]"></i>
                    <span>E-Faktur</span>
                  </button>
                </td>
              </tr>

            </tbody>
          </table>
        </div>
      </section>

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

    document.querySelectorAll('.order-row').forEach(row => {
      const match = status === 'all' || row.dataset.status === status;
      row.style.display = match ? '' : 'none';
    });
  }
</script>
@endpush