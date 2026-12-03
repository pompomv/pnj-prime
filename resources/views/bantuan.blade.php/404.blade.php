@extends('layouts.app')

@section('title', 'Error 404 - Halaman Tidak Ditemukan | PNJ Prime')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-16 sm:py-24 text-center space-y-6">

  <!-- Stylized 404 Visual -->
  <div class="inline-flex items-center justify-center gap-3 select-none">
    <span class="text-6xl sm:text-8xl font-extrabold text-[#DFCBBB] tracking-tight">4</span>
    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white border border-[#E7D4C5] shadow-sm flex items-center justify-center text-[#04786B]">
      <i data-lucide="search-x" class="w-8 h-8 sm:w-10 sm:h-10"></i>
    </div>
    <span class="text-6xl sm:text-8xl font-extrabold text-[#DFCBBB] tracking-tight">4</span>
  </div>

  <!-- Error Badge -->
  <div>
    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-[#ECD8C8] text-[#8C5828] text-[10px] font-bold uppercase tracking-wider">
      Error 404 • Page Not Found
    </span>
  </div>

  <!-- Copy -->
  <div class="space-y-2">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
      Ups! Halaman yang Anda cari tidak ada.
    </h1>
    <p class="text-xs sm:text-sm text-slate-500 max-w-md mx-auto leading-relaxed">
      Halaman mungkin telah dipindahkan, tautan sudah kedaluwarsa, atau alamat URL yang Anda masukkan kurang tepat.
    </p>
  </div>

  <!-- Action Buttons -->
  <div class="flex flex-wrap items-center justify-center gap-3 pt-1">
    <a href="{{ url('/beranda') }}"
       class="inline-flex items-center gap-2 bg-[#04786B] hover:bg-[#036257] text-white font-bold text-xs sm:text-sm px-5 py-3 rounded-xl shadow-sm transition">
      <i data-lucide="home" class="w-4 h-4"></i>
      <span>Kembali ke Beranda</span>
    </a>
    <a href="{{ url('/katalog') }}"
       class="inline-flex items-center gap-2 bg-white hover:bg-[#FAF6F2] text-slate-800 border border-[#E7D4C5] font-semibold text-xs sm:text-sm px-5 py-3 rounded-xl transition">
      <i data-lucide="search" class="w-4 h-4 text-[#04786B]"></i>
      <span>Cari Produk & Inovasi</span>
    </a>
  </div>

  <!-- Mini Help Card -->
  <div class="max-w-md mx-auto pt-4">
    <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] shadow-2xs flex items-center justify-between gap-3 text-left">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
          <i data-lucide="help-circle" class="w-4 h-4"></i>
        </div>
        <div>
          <div class="text-xs font-bold text-slate-900">Butuh bantuan lebih lanjut?</div>
          <div class="text-[11px] text-slate-500">Tim dukungan PNJ Prime siap membantu Anda.</div>
        </div>
      </div>
      <a href="{{ url('/bantuan') }}" class="text-xs font-bold text-[#04786B] hover:underline shrink-0">
        Hubungi Pusat Bantuan →
      </a>
    </div>
  </div>

</div>
@endsection