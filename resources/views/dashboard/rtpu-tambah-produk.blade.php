@extends('layouts.rtpu', ['activeMenu' => 'inventaris', 'breadcrumb' => 'Siap Diterbitkan ke Etalase'])

@section('title', 'Tambah Produk dari Hasil Kurasi Riset - PNJ Prime')

@section('content')
@php $fmt = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.'); @endphp

<div class="bg-white rounded-3xl p-6 border border-[#F0E2D6] flex flex-wrap items-center justify-between gap-4">
  <div>
    <div class="text-[10px] font-extrabold uppercase text-[#04786B]">Penetapan Portofolio Hasil Riset</div>
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Produk &amp; Layanan Siap Publikasi</h1>
    <p class="text-xs text-slate-600 mt-1">Daftar inovasi yang telah lolos kurasi dan ditetapkan harga jual resminya, siap diterbitkan ke katalog publik PNJ Prime.</p>
  </div>
  <div class="flex gap-3">
    <div class="px-4 py-3 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3] text-center">
      <div class="text-[9px] font-extrabold uppercase text-slate-400">Siap Diterbitkan</div>
      <div class="text-lg font-extrabold">{{ $siapPublikasi->count() }} Item</div>
    </div>
    <a href="{{ route('dashboard') }}" class="px-4 py-3 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3] flex items-center text-xs font-bold text-[#04786B] hover:bg-[#F2E4D7] transition">
      &larr; Kembali ke Inventaris
    </a>
  </div>
</div>

@if ($siapPublikasi->isEmpty())
  <div class="bg-white rounded-3xl p-10 border border-[#F0E2D6] text-center space-y-3">
    <p class="text-xs text-slate-500">Tidak ada produk/layanan baru yang menunggu publikasi (semua yang sudah ditetapkan harganya telah tayang atau masih dalam tahap kurasi/penetapan harga).</p>
    <div class="flex justify-center gap-2 text-xs">
      <a href="{{ route('rtpu.kurasi.index') }}" class="px-4 py-2 rounded-xl bg-[#FAF4EE] border border-[#E7D4C5] font-bold text-slate-700">Cek Review Usulan</a>
      <a href="{{ route('harga.index') }}" class="px-4 py-2 rounded-xl bg-[#04786B] text-white font-bold">Cek Penetapan Harga</a>
    </div>
  </div>
@else
  <div class="space-y-4">
    @foreach ($siapPublikasi as $item)
      @php
        $isJasa = $item->tipe_item === 'jasa';
        $imgUrl = $item->url_foto_prototipe ?: ($isJasa
            ? 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=600&q=80'
            : 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80');
        $hppVal = (float) ($item->hpp ?? 0);
        $jualVal = (float) ($item->harga_jual ?? 0);
        $marginPct = $hppVal > 0 ? number_format((($jualVal - $hppVal) / $hppVal) * 100, 1) : '0.0';
      @endphp
      <div class="bg-white rounded-3xl p-5 border border-[#F0E2D6] flex flex-col md:flex-row gap-5 items-center">
        <div class="relative w-full md:w-52 h-40 rounded-2xl overflow-hidden bg-slate-800 shrink-0">
          <img src="{{ $imgUrl }}" alt="{{ $item->judul }}" class="w-full h-full object-cover opacity-90" />
          <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-lg bg-[#04786B] text-white text-[10px] font-extrabold">{{ $item->tipe_label }}</span>
        </div>
        <div class="flex-1 space-y-3 w-full">
          <div class="flex flex-wrap justify-between gap-2 text-[10px]">
            <span class="font-mono font-extrabold text-[#04786B]">{{ $item->status_label }}</span>
            <span class="text-[#04786B] font-bold">&#10003; Harga ditetapkan: {{ $item->harga_ditetapkan_pada?->translatedFormat('d M Y') ?? '-' }}</span>
          </div>
          <h2 class="text-lg font-extrabold text-slate-900">{{ $item->judul }}</h2>
          <p class="text-[11px] text-slate-500">Pengaju: {{ $item->pengaju?->name ?? '-' }}</p>
          <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
            <div class="flex gap-6">
              <div>
                <div class="text-[9px] uppercase font-bold text-slate-400">HPP Dasar Riset</div>
                <div class="text-sm font-extrabold">{{ $fmt($hppVal) }}</div>
              </div>
              <div>
                <div class="text-[9px] uppercase font-bold text-[#04786B]">Harga Jual BLU (+{{ $marginPct }}% Margin)</div>
                <div class="text-lg font-extrabold text-[#04786B]">{{ $fmt($jualVal) }}</div>
              </div>
            </div>
            <a href="{{ route('rtpu.publikasi.index', ['inovasi_id' => $item->id]) }}"
               class="px-4 py-2 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold transition">
              Pilih &amp; Terbitkan ke Etalase &rarr;
            </a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endif
@endsection
