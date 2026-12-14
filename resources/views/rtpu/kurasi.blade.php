@extends('layouts.rtpu', ['activeMenu' => 'kurasi', 'breadcrumb' => 'Review & Kurasi Usulan'])

@section('title', 'Review & Kurasi Usulan Inovasi - Admin RTPU PNJ Prime')

@section('content')
<div>
  <span class="px-2.5 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold uppercase">● Review Usulan Jurusan / P3M</span>
  <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">Review &amp; Kurasi Usulan Inovasi</h1>
  <p class="text-xs text-slate-600 mt-1">Tinjau kelayakan usulan inovasi yang diajukan P3M/Admin Jurusan sebelum dilanjutkan ke penetapan HPP &amp; harga jual.</p>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
  <div class="bg-white rounded-2xl p-5 border border-amber-200 shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-amber-700">Menunggu Review RTPU</div>
    <div class="text-2xl font-extrabold text-amber-700 mt-1">{{ $stats['menunggu'] }}</div>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-rose-200 shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-rose-700">Dikembalikan / Revisi</div>
    <div class="text-2xl font-extrabold text-rose-700 mt-1">{{ $stats['revisi'] }}</div>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-emerald-200 shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-emerald-700">Disetujui (Siap Harga)</div>
    <div class="text-2xl font-extrabold text-[#04786B] mt-1">{{ $stats['lolos_p3m'] }}</div>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-slate-400">Total Usulan Masuk</div>
    <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['semua'] }}</div>
  </div>
</div>

<!-- Filter & Search -->
<div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] shadow-2xs flex flex-wrap items-center justify-between gap-3">
  <div class="flex flex-wrap items-center gap-1.5 text-xs font-bold">
    @foreach ([
      'menunggu'  => 'Menunggu (' . $stats['menunggu'] . ')',
      'revisi'    => 'Revisi (' . $stats['revisi'] . ')',
      'lolos_p3m' => 'Disetujui (' . $stats['lolos_p3m'] . ')',
      'ditolak'   => 'Ditolak (' . $stats['ditolak'] . ')',
      'semua'     => 'Semua (' . $stats['semua'] . ')',
    ] as $key => $label)
      <a href="{{ route('rtpu.kurasi.index', array_filter(['status' => $key, 'q' => $search])) }}"
         class="px-3.5 py-2 rounded-xl transition {{ $status === $key ? 'bg-[#04786B] text-white' : 'bg-[#FAF4EE] text-slate-600 hover:text-[#04786B]' }}">
        {{ $label }}
      </a>
    @endforeach
  </div>

  <form action="{{ route('rtpu.kurasi.index') }}" method="GET" class="flex items-center gap-2">
    <input type="hidden" name="status" value="{{ $status }}">
    <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul atau pengaju..."
           class="px-3.5 py-2 text-xs rounded-xl bg-[#FAF4EE] border border-[#E7D4C5] focus:outline-none focus:border-[#04786B] w-56">
    <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#04786B] text-white text-xs font-bold hover:bg-[#036257] transition">Cari</button>
  </form>
</div>

<!-- Tabel Usulan -->
<section class="bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
  @if ($inovasiList->isEmpty())
    <div class="p-10 text-center text-xs text-slate-500">Tidak ada usulan inovasi pada filter ini.</div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-[#FCF9F6]">
            <th class="py-3.5 px-5">Judul Inovasi</th>
            <th class="py-3.5 px-4">Tipe</th>
            <th class="py-3.5 px-4">Pemilik / Pengaju</th>
            <th class="py-3.5 px-4">HPP Usulan</th>
            <th class="py-3.5 px-4">Status</th>
            <th class="py-3.5 px-5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach ($inovasiList as $item)
            @php
              $badge = match ($item->status_kurasi) {
                'lolos_p3m' => 'bg-emerald-50 text-emerald-700',
                'revisi'    => 'bg-amber-50 text-amber-700',
                'ditolak'   => 'bg-rose-50 text-rose-700',
                default     => 'bg-[#E6F4F1] text-[#04786B]',
              };
            @endphp
            <tr class="hover:bg-[#FCF9F6] transition">
              <td class="py-4 px-5">
                <div class="font-bold text-slate-900">{{ $item->judul }}</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Diajukan {{ $item->created_at?->translatedFormat('d M Y') }}</div>
              </td>
              <td class="py-4 px-4 whitespace-nowrap">{{ $item->tipe_label }}</td>
              <td class="py-4 px-4">{{ $item->pengaju?->name ?? '-' }}</td>
              <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">{{ $item->hpp_format }}</td>
              <td class="py-4 px-4 whitespace-nowrap">
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $badge }}">{{ $item->status_label }}</span>
              </td>
              <td class="py-4 px-5 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  @if (in_array($item->status_kurasi, ['menunggu_validasi', 'revisi'], true))
                    <a href="{{ route('kurasi.show', $item->id) }}" class="px-3 py-1.5 rounded-lg bg-[#04786B] hover:bg-[#036257] text-white font-bold transition">
                      Review / Kurasi
                    </a>
                  @else
                    <a href="{{ route('inovasi.show', $item->id) }}" class="px-2.5 py-1.5 rounded-lg bg-[#FAF4EE] border border-[#E7D4C5] text-slate-700 font-semibold">Detail</a>
                    @if ($item->status_kurasi === 'lolos_p3m' && ! $item->harga_jual)
                      <a href="{{ route('harga.form', $item->id) }}" class="px-3 py-1.5 rounded-lg bg-[#04786B] text-white font-bold">Tetapkan Harga</a>
                    @endif
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @if ($inovasiList->hasPages())
      <div class="p-4 border-t border-slate-100">{{ $inovasiList->links() }}</div>
    @endif
  @endif
</section>
@endsection
