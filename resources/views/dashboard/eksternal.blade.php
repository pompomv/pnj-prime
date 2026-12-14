@extends('layouts.app')

@section('title', 'Dashboard Mitra & Eksternal - PNJ Prime')

@section('content')
@php
  $displayUser = $user ?? Auth::user();
  $fmt = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
  $orders = $transaksiList ?? $transaksis ?? collect();
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-7">

  <!-- Header -->
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
      <span class="text-[10px] font-bold tracking-widest text-[#04786B] uppercase">
        Portal Mitra Industri &amp; Pengguna Eksternal
      </span>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
        Selamat Datang, <span class="text-[#04786B]">{{ $displayUser->name }}</span>
      </h1>
      <p class="text-xs text-slate-500 mt-1">
        Pantau status pemesanan produk inovasi terapan, jadwal pengujian laboratorium, serta unggah bukti pembayaran BLU PNJ.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
      <a href="{{ route('pesanan.index') }}"
         class="inline-flex items-center gap-2 bg-white hover:bg-[#FAF6F2] text-slate-800 border border-[#E7D4C5] font-semibold text-xs px-4 py-2.5 rounded-xl transition">
        <i data-lucide="clipboard-list" class="w-4 h-4 text-[#04786B]"></i>
        <span>Profil Pesanan ({{ $stats['total_pesanan'] ?? $orders->count() }})</span>
      </a>
      <a href="{{ route('keranjang.index') }}"
         class="inline-flex items-center gap-2 bg-white hover:bg-[#FAF6F2] text-slate-800 border border-[#E7D4C5] font-semibold text-xs px-4 py-2.5 rounded-xl transition">
        <i data-lucide="shopping-cart" class="w-4 h-4 text-[#04786B]"></i>
        <span>Keranjang &amp; Bayar</span>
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
    <a href="{{ route('pesanan.index') }}" class="bg-white rounded-2xl p-5 border border-[#F0E2D6] hover:border-[#04786B]/40 shadow-2xs flex items-center justify-between transition">
      <div>
        <p class="text-xs font-medium text-slate-500">Total Pesanan</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_pesanan'] ?? 0 }}</p>
        <p class="text-[11px] text-[#04786B] font-semibold mt-1">Lihat Profil Pesanan &rarr;</p>
      </div>
      <div class="w-11 h-11 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
        <i data-lucide="package" class="w-5 h-5"></i>
      </div>
    </a>

    <a href="{{ route('pesanan.index') }}" class="bg-white rounded-2xl p-5 border border-[#F0E2D6] hover:border-amber-300 shadow-2xs flex items-center justify-between transition">
      <div>
        <p class="text-xs font-medium text-slate-500">Menunggu Verifikasi / Bayar</p>
        <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['menunggu_verifikasi'] ?? 0 }}</p>
        <p class="text-[11px] text-slate-400 mt-1">Validasi bukti transfer BLU</p>
      </div>
      <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
        <i data-lucide="clock" class="w-5 h-5"></i>
      </div>
    </a>

    <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs flex items-center justify-between">
      <div>
        <p class="text-xs font-medium text-slate-500">Jadwal Pengujian Lab</p>
        <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['jadwal_terjadwal'] ?? 0 }}</p>
        <p class="text-[11px] text-[#04786B] font-semibold mt-1">
          {{ $jadwalMendatang?->waktu_mulai?->translatedFormat('d M Y • H:i') ?? 'Belum ada jadwal' }}
        </p>
      </div>
      <div class="w-11 h-11 rounded-xl bg-[#FBECE0] text-[#8C5828] flex items-center justify-center">
        <i data-lucide="calendar-check" class="w-5 h-5"></i>
      </div>
    </div>

    <a href="{{ route('pesanan.index') }}" class="bg-white rounded-2xl p-5 border border-[#F0E2D6] hover:border-[#04786B]/40 shadow-2xs flex items-center justify-between transition">
      <div>
        <p class="text-xs font-medium text-slate-500">Pesanan Terkonfirmasi Lunas</p>
        <p class="text-2xl font-extrabold text-[#04786B] mt-1">{{ $stats['lunas'] ?? 0 }}</p>
        <p class="text-[11px] text-slate-400 mt-1">Siap cetak invoice resmi</p>
      </div>
      <div class="w-11 h-11 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
        <i data-lucide="file-check-2" class="w-5 h-5"></i>
      </div>
    </a>
  </div>

  <!-- Main 2-Column Content -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- Riwayat Transaksi (8 Cols) -->
    <section class="lg:col-span-8 bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
      <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 class="text-base font-bold text-slate-900">Riwayat Pemesanan &amp; Transaksi</h2>
          <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi produk inovasi dan layanan pengujian laboratorium Anda.</p>
        </div>
        <a href="{{ route('pesanan.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#E6F4F1] hover:bg-[#d5ece6] text-[#04786B] text-[11px] font-bold transition">
          <span>Buka Profil Pesanan</span>
          <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </a>
      </div>

      @if ($orders->isEmpty())
        <div class="p-10 text-center space-y-3">
          <div class="w-12 h-12 mx-auto rounded-2xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
            <i data-lucide="shopping-bag" class="w-6 h-6"></i>
          </div>
          <h3 class="text-sm font-bold text-slate-900">Belum ada transaksi</h3>
          <p class="text-xs text-slate-500 max-w-sm mx-auto">Mulai pesan produk inovasi terapan atau layanan uji laboratorium melalui katalog PNJ Prime.</p>
          <a href="{{ url('/katalog') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#04786B] text-white text-xs font-bold hover:bg-[#036257]">
            Jelajahi Katalog
          </a>
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-[#FCF9F6] border-b border-slate-100 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                <th class="py-3.5 px-5">Kode &amp; Item</th>
                <th class="py-3.5 px-4">Kategori</th>
                <th class="py-3.5 px-4">Total Tagihan</th>
                <th class="py-3.5 px-4">Status</th>
                <th class="py-3.5 px-5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
              @foreach ($orders->take(6) as $trx)
                @php
                  $firstItem  = $trx->items->first();
                  $extraCount = max(0, $trx->items->count() - 1);
                  $isJasa     = $firstItem?->tipe_item === 'jasa';
                  $hasBukti   = ! empty($trx->url_bukti_pembayaran);
                  $statusBadge = match (true) {
                    $trx->status_pembayaran === 'lunas'                           => ['bg-emerald-50 text-emerald-700', 'bg-emerald-500', 'Lunas'],
                    $trx->status_pembayaran === 'menunggu_pembayaran' && $hasBukti => ['bg-[#E6F4F1] text-[#04786B]', 'bg-[#04786B]', 'Menunggu Verifikasi RTPU'],
                    $trx->status_pembayaran === 'menunggu_pembayaran'             => ['bg-amber-50 text-amber-700', 'bg-amber-500', 'Menunggu Pembayaran'],
                    default                                                       => ['bg-slate-100 text-slate-600', 'bg-slate-400', ucfirst(str_replace('_', ' ', $trx->status_pembayaran))],
                  };
                @endphp
                <tr class="hover:bg-[#FCF9F6] transition">
                  <td class="py-4 px-5">
                    <a href="{{ route('pesanan.show', $trx->id) }}" class="text-[10px] font-mono font-bold text-[#04786B] hover:underline">
                      #{{ $trx->nomor_order }}
                    </a>
                    <div class="font-bold text-slate-900 mt-0.5">
                      {{ $firstItem?->judul_saat_transaksi ?? 'Pesanan PNJ Prime' }}
                      @if ($extraCount > 0)
                        <span class="text-[11px] font-normal text-slate-500">(+{{ $extraCount }} item)</span>
                      @endif
                    </div>
                  </td>
                  <td class="py-4 px-4 whitespace-nowrap">
                    <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold {{ $isJasa ? 'bg-[#FBECE0] text-[#8C5828]' : 'bg-[#E6F4F1] text-[#04786B]' }}">
                      {{ $isJasa ? 'Jasa Lab' : 'Produk Inovasi' }}
                    </span>
                  </td>
                  <td class="py-4 px-4 font-extrabold text-slate-900 whitespace-nowrap">{{ $fmt($trx->total_harga) }}</td>
                  <td class="py-4 px-4 whitespace-nowrap">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $statusBadge[0] }} text-[11px] font-semibold">
                      <span class="w-1.5 h-1.5 rounded-full {{ $statusBadge[1] }}"></span>
                      {{ $statusBadge[2] }}
                    </span>
                  </td>
                  <td class="py-4 px-5 text-right whitespace-nowrap">
                    <a href="{{ route('pesanan.show', $trx->id) }}" class="inline-flex items-center gap-1 text-[#04786B] font-bold hover:underline">
                      <span>{{ $trx->status_pembayaran === 'menunggu_pembayaran' && ! $hasBukti ? 'Bayar / Detail' : 'Detail Pesanan' }}</span>
                      <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>

    <!-- Right Sidebar (4 Cols) -->
    <div class="lg:col-span-4 space-y-5">
      <!-- Jadwal Pengujian Terdekat -->
      <section class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs space-y-4">
        <div class="flex items-center justify-between">
          <h3 class="text-sm font-bold text-slate-900">Jadwal Pengujian Mendatang</h3>
          <span class="px-2 py-0.5 rounded bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">
            {{ $jadwalMendatang ? 'Terkonfirmasi' : 'Info Lab' }}
          </span>
        </div>

        @if ($jadwalMendatang)
          <div class="p-3.5 rounded-xl bg-[#FCF9F6] border border-[#F0E2D6] space-y-2">
            <div class="flex items-center gap-2 text-xs font-bold text-[#04786B]">
              <i data-lucide="calendar" class="w-4 h-4"></i>
              <span>{{ $jadwalMendatang->waktu_mulai?->translatedFormat('l, d F Y • H:i') }} WIB</span>
            </div>
            <p class="text-xs font-bold text-slate-900">{{ $jadwalMendatang->detailTransaksi?->judul_saat_transaksi ?? 'Layanan Uji Lab' }}</p>
            <p class="text-[11px] text-slate-500">{{ $jadwalMendatang->lokasi ?? 'Laboratorium PNJ Depok' }}</p>
          </div>
        @else
          <div class="p-3.5 rounded-xl bg-[#FCF9F6] border border-[#F0E2D6] text-xs text-slate-500">
            Belum ada jadwal pengujian lab yang terkonfirmasi.
          </div>
        @endif
      </section>

      <!-- Pintasan Profil & Pesanan -->
      <section class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs space-y-3">
        <h3 class="text-sm font-bold text-slate-900">Akses Cepat Akun</h3>
        <div class="space-y-2 text-xs">
          <a href="{{ route('pesanan.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#FAF6F2] hover:bg-[#F3E6D8] transition">
            <span class="font-semibold text-slate-800">Profil &amp; Riwayat Pesanan</span>
            <i data-lucide="arrow-right" class="w-4 h-4 text-[#04786B]"></i>
          </a>
          <a href="{{ route('keranjang.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#FAF6F2] hover:bg-[#F3E6D8] transition">
            <span class="font-semibold text-slate-800">Keranjang Belanja</span>
            <i data-lucide="shopping-cart" class="w-4 h-4 text-[#04786B]"></i>
          </a>
          <a href="{{ url('/bantuan') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#FAF6F2] hover:bg-[#F3E6D8] transition">
            <span class="font-semibold text-slate-800">Pusat Bantuan BLU PNJ</span>
            <i data-lucide="help-circle" class="w-4 h-4 text-[#04786B]"></i>
          </a>
        </div>
      </section>
    </div>

  </div>
</div>
@endsection
