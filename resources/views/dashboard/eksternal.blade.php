@extends('layouts.app')

@section('title', 'Dashboard Mitra & Eksternal - PNJ Prime')

@section('content')
@php
  $displayUser = $user ?? Auth::user() ?? (object) ['name' => 'Budi Santoso', 'email' => 'budi.santoso@mitra-industri.co.id'];
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-7">

  <!-- Header -->
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
      <span class="text-[10px] font-bold tracking-widest text-[#04786B] uppercase">
        Portal Mitra Industri & Pengguna Eksternal
      </span>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
        Selamat Datang, <span class="text-[#04786B]">{{ $displayUser->name }}</span>
      </h1>
      <p class="text-xs text-slate-500 mt-1">
        Pantau status pemesanan produk inovasi terapan, jadwal pengujian laboratorium, serta dokumen BAST & sertifikat resmi PNJ.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
      <a href="{{ url('/keranjang') }}"
         class="inline-flex items-center gap-2 bg-white hover:bg-[#FAF6F2] text-slate-800 border border-[#E7D4C5] font-semibold text-xs px-4 py-2.5 rounded-xl transition">
        <i data-lucide="shopping-cart" class="w-4 h-4 text-[#04786B]"></i>
        <span>Keranjang & Bayar</span>
      </a>
      <a href="{{ url('/katalog') }}"
         class="inline-flex items-center gap-2 bg-[#04786B] hover:bg-[#036257] text-white font-semibold text-xs px-4 py-2.5 rounded-xl shadow-2xs transition">
        <i data-lucide="compass" class="w-4 h-4"></i>
        <span>Jelajahi Katalog</span>
      </a>
    </div>
  </div>

  <!-- 4 Stat Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs flex items-center justify-between">
      <div>
        <p class="text-xs font-medium text-slate-500">Total Pesanan</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['transaksi'] ?? 3 }}</p>
        <p class="text-[11px] text-[#04786B] font-semibold mt-1">Akun Terverifikasi KYC</p>
      </div>
      <div class="w-11 h-11 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
        <i data-lucide="package" class="w-5 h-5"></i>
      </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs flex items-center justify-between">
      <div>
        <p class="text-xs font-medium text-slate-500">Menunggu Verifikasi BLU</p>
        <p class="text-2xl font-extrabold text-amber-600 mt-1">1</p>
        <p class="text-[11px] text-slate-400 mt-1">Validasi bukti transfer</p>
      </div>
      <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
        <i data-lucide="clock" class="w-5 h-5"></i>
      </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs flex items-center justify-between">
      <div>
        <p class="text-xs font-medium text-slate-500">Jadwal Pengujian Lab</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">1</p>
        <p class="text-[11px] text-[#04786B] font-semibold mt-1">28 Nov 2026 • 09:00 WIB</p>
      </div>
      <div class="w-11 h-11 rounded-xl bg-[#FBECE0] text-[#8C5828] flex items-center justify-center">
        <i data-lucide="calendar-check" class="w-5 h-5"></i>
      </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs flex items-center justify-between">
      <div>
        <p class="text-xs font-medium text-slate-500">Sertifikat & BAST Terbit</p>
        <p class="text-2xl font-extrabold text-[#04786B] mt-1">2</p>
        <p class="text-[11px] text-slate-400 mt-1">Siap diunduh (PDF)</p>
      </div>
      <div class="w-11 h-11 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
        <i data-lucide="file-check-2" class="w-5 h-5"></i>
      </div>
    </div>
  </div>

  <!-- Main 2-Column Content -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- Riwayat Transaksi (8 Cols) -->
    <section class="lg:col-span-8 bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
      <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
        <div>
          <h2 class="text-base font-bold text-slate-900">Riwayat Pemesanan & Transaksi</h2>
          <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi produk inovasi dan layanan pengujian laboratorium Anda.</p>
        </div>
        <span class="px-3 py-1 rounded-full bg-[#FAF4EE] text-slate-600 text-[11px] font-semibold">
          Tahun Anggaran 2026
        </span>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-[#FCF9F6] border-b border-slate-100 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
              <th class="py-3.5 px-5">Kode & Item</th>
              <th class="py-3.5 px-4">Kategori</th>
              <th class="py-3.5 px-4">Total Tagihan</th>
              <th class="py-3.5 px-4">Status</th>
              <th class="py-3.5 px-5 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            @forelse ($transaksis ?? [] as $trx)
              <tr class="hover:bg-[#FCF9F6] transition">
                <td class="py-4 px-5 font-bold text-slate-900">#{{ $trx->kode_transaksi ?? $trx->id }}</td>
                <td class="py-4 px-4 text-slate-600">Layanan PNJ Prime</td>
                <td class="py-4 px-4 font-bold text-[#04786B]">Rp {{ number_format($trx->total_harga ?? 0, 0, ',', '.') }}</td>
                <td class="py-4 px-4">
                  <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-semibold">
                    {{ ucfirst($trx->status ?? 'Diproses') }}
                  </span>
                </td>
                <td class="py-4 px-5 text-right">
                  <a href="{{ url('/profil-pesanan') }}" class="text-[#04786B] font-semibold hover:underline">Detail</a>
                </td>
              </tr>
            @empty
              <!-- Sample Data 1 -->
              <tr class="hover:bg-[#FCF9F6] transition">
                <td class="py-4 px-5">
                  <div class="text-[10px] font-mono text-slate-400">#PNJ-INV-2026-0891</div>
                  <div class="font-bold text-slate-900 mt-0.5">Sistem IoT Monitoring Getaran CNC</div>
                </td>
                <td class="py-4 px-4">
                  <span class="px-2.5 py-0.5 rounded-md bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">Produk Inovasi</span>
                </td>
                <td class="py-4 px-4 font-extrabold text-slate-900">Rp 9.435.000</td>
                <td class="py-4 px-4">
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    Verifikasi BLU
                  </span>
                </td>
                <td class="py-4 px-5 text-right">
                  <a href="{{ url('/profil-pesanan') }}" class="text-[#04786B] font-semibold hover:underline">Lihat Invoice</a>
                </td>
              </tr>

              <!-- Sample Data 2 -->
              <tr class="hover:bg-[#FCF9F6] transition">
                <td class="py-4 px-5">
                  <div class="text-[10px] font-mono text-slate-400">#PNJ-INV-2026-0845</div>
                  <div class="font-bold text-slate-900 mt-0.5">Pengujian Tingkat Kebisingan ISO 16283</div>
                </td>
                <td class="py-4 px-4">
                  <span class="px-2.5 py-0.5 rounded-md bg-[#FBECE0] text-[#8C5828] text-[10px] font-bold">Jasa Lab</span>
                </td>
                <td class="py-4 px-4 font-extrabold text-slate-900">Rp 4.995.000</td>
                <td class="py-4 px-4">
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-[11px] font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                    Terjadwal Lab
                  </span>
                </td>
                <td class="py-4 px-5 text-right">
                  <a href="#" class="text-[#04786B] font-semibold hover:underline">Tiket Uji</a>
                </td>
              </tr>

              <!-- Sample Data 3 -->
              <tr class="hover:bg-[#FCF9F6] transition">
                <td class="py-4 px-5">
                  <div class="text-[10px] font-mono text-slate-400">#PNJ-INV-2026-0790</div>
                  <div class="font-bold text-slate-900 mt-0.5">Uji Kalibrasi Presisi Dimensi & Torsi</div>
                </td>
                <td class="py-4 px-4">
                  <span class="px-2.5 py-0.5 rounded-md bg-[#FBECE0] text-[#8C5828] text-[10px] font-bold">Kalibrasi KAN</span>
                </td>
                <td class="py-4 px-4 font-extrabold text-slate-900">Rp 3.108.000</td>
                <td class="py-4 px-4">
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Selesai • BAST
                  </span>
                </td>
                <td class="py-4 px-5 text-right">
                  <a href="#" class="inline-flex items-center gap-1 text-[#04786B] font-semibold hover:underline">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Sertifikat</span>
                  </a>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>

    <!-- Right Sidebar (4 Cols) -->
    <div class="lg:col-span-4 space-y-5">
      <!-- Jadwal Pengujian Terdekat -->
      <section class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs space-y-4">
        <div class="flex items-center justify-between">
          <h3 class="text-sm font-bold text-slate-900">Jadwal Pengujian Mendatang</h3>
          <span class="px-2 py-0.5 rounded bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">Terkonfirmasi</span>
        </div>

        <div class="p-3.5 rounded-xl bg-[#FCF9F6] border border-[#F0E2D6] space-y-2">
          <div class="flex items-center gap-2 text-xs font-bold text-[#04786B]">
            <i data-lucide="calendar" class="w-4 h-4"></i>
            <span>Sabtu, 28 November 2026 • 09:00 WIB</span>
          </div>
          <p class="text-xs font-bold text-slate-900">Pengujian Tingkat Kebisingan & Insulasi Ruang</p>
          <p class="text-[11px] text-slate-500">Lab Akustik & Getaran, Gedung Teknik Mesin PNJ Depok</p>
        </div>
      </section>

      <!-- Pusat Dokumen Resmi -->
      <section class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs space-y-3">
        <h3 class="text-sm font-bold text-slate-900">Dokumen & Legalitas BLU</h3>
        <div class="space-y-2 text-xs">
          <a href="#" class="flex items-center justify-between p-3 rounded-xl bg-[#FAF6F2] hover:bg-[#F3E6D8] transition">
            <span class="font-semibold text-slate-800">e-Faktur Pajak #010.004-26</span>
            <i data-lucide="download" class="w-4 h-4 text-[#04786B]"></i>
          </a>
          <a href="#" class="flex items-center justify-between p-3 rounded-xl bg-[#FAF6F2] hover:bg-[#F3E6D8] transition">
            <span class="font-semibold text-slate-800">Sertifikat Kalibrasi KAN #KAL-88</span>
            <i data-lucide="download" class="w-4 h-4 text-[#04786B]"></i>
          </a>
          <a href="#" class="flex items-center justify-between p-3 rounded-xl bg-[#FAF6F2] hover:bg-[#F3E6D8] transition">
            <span class="font-semibold text-slate-800">Berita Acara Serah Terima (BAST)</span>
            <i data-lucide="download" class="w-4 h-4 text-[#04786B]"></i>
          </a>
        </div>
      </section>
    </div>

  </div>
</div>
@endsection