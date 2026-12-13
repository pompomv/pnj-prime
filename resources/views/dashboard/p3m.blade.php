@extends('layouts.p3m', ['activeMenu' => 'dashboard', 'breadcrumb' => 'Kelola & Kurasi Usulan'])

@section('title', 'Pengelolaan & Kurasi Usulan Inovasi - P3M PNJ Prime')

@section('content')
@php
  use App\Support\RolePermissions;
  $canPengajuan = RolePermissions::allows($user, 'pengajuan');
  $canKurasi    = RolePermissions::allows($user, 'kurasi');
  $canHpp       = RolePermissions::allows($user, 'hpp');
@endphp

<!-- Title & Actions -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
  <div class="space-y-1 max-w-2xl">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pengelolaan &amp; Kurasi Usulan Inovasi</h1>
    <p class="text-xs text-slate-600">
      Kelola pengajuan inovasi jurusan, verifikasi kelayakan teknis (kurasi), dan akses modul sesuai matriks hak akses dari Admin RTPU.
    </p>
  </div>

  <div class="flex flex-wrap items-center gap-2.5 shrink-0">
    @if ($canPengajuan)
      <a href="{{ route('p3m.ajukan') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold shadow-xs transition">
        <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
        <span>Ajukan Inovasi Baru</span>
      </a>
    @endif
    @if ($canHpp)
      <a href="{{ route('harga.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white border border-[#E7D4C5] text-xs font-bold text-[#04786B] hover:bg-[#FCF6F0] transition">
        <i data-lucide="badge-dollar-sign" class="w-3.5 h-3.5"></i>
        <span>Penetapan HPP &amp; Harga</span>
      </a>
    @endif
  </div>
</div>

<!-- 4 SUMMARY CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-slate-400">Total Usulan Inovasi</div>
    <div class="text-3xl font-extrabold text-slate-900 mt-1.5">{{ $stats['total'] }}</div>
    <div class="text-[11px] text-slate-500 mt-1">Tercatat di PostgreSQL PNJ Prime</div>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-amber-200 shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-amber-700">Menunggu Validasi P3M</div>
    <div class="text-3xl font-extrabold text-amber-700 mt-1.5">{{ $stats['menunggu'] }}</div>
    <div class="text-[11px] text-slate-500 mt-1">Perlu ditinjau &amp; dikurasi</div>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-slate-400">Perlu Revisi</div>
    <div class="text-3xl font-extrabold text-rose-600 mt-1.5">{{ $stats['revisi'] }}</div>
    <div class="text-[11px] text-slate-500 mt-1">Menunggu pembaruan berkas</div>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-emerald-200 shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-emerald-700">Lolos Kurasi P3M</div>
    <div class="text-3xl font-extrabold text-[#04786B] mt-1.5">{{ $stats['lolos'] }}</div>
    <div class="text-[11px] text-slate-500 mt-1">Siap penetapan HPP &amp; etalase</div>
  </div>
</div>

<!-- Antrean Kurasi -->
<section id="antrian-kurasi" class="bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
  <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
    <div>
      <h2 class="text-base font-extrabold text-slate-900">Antrean Kurasi &amp; Validasi ({{ $antrian->count() }})</h2>
      <p class="text-xs text-slate-500 mt-0.5">Usulan produk riset dan layanan lab dengan status menunggu validasi atau revisi.</p>
    </div>
    <input type="text" onkeyup="filterUsulanP3m(this.value)" placeholder="Cari judul atau pengaju..."
           class="px-3.5 py-2 rounded-xl bg-[#FAF4EE] border border-[#E7D4C5] text-xs focus:outline-none focus:border-[#04786B] w-60" />
  </div>

  @if ($antrian->isEmpty())
    <div class="p-10 text-center text-xs text-slate-500">Tidak ada antrean kurasi yang menunggu saat ini.</div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-[#FCF9F6]">
            <th class="py-3.5 px-5">Judul Inovasi</th>
            <th class="py-3.5 px-4">Tipe</th>
            <th class="py-3.5 px-4">Pengaju</th>
            <th class="py-3.5 px-4">HPP Usulan</th>
            <th class="py-3.5 px-4">Status</th>
            <th class="py-3.5 px-5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach ($antrian as $item)
            <tr class="p3m-row hover:bg-[#FCF9F6] transition" data-search="{{ strtolower($item->judul . ' ' . ($item->pengaju?->name ?? '')) }}">
              <td class="py-4 px-5">
                <div class="font-bold text-slate-900">{{ $item->judul }}</div>
                <div class="text-[10px] text-slate-400 mt-0.5">Diajukan {{ $item->created_at?->translatedFormat('d M Y') }}</div>
              </td>
              <td class="py-4 px-4 whitespace-nowrap">{{ $item->tipe_label }}</td>
              <td class="py-4 px-4">{{ $item->pengaju?->name ?? '-' }}</td>
              <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">{{ $item->hpp_format }}</td>
              <td class="py-4 px-4 whitespace-nowrap">
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $item->status_kurasi === 'revisi' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700' }}">
                  {{ $item->status_label }}
                </span>
              </td>
              <td class="py-4 px-5 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <a href="{{ route('inovasi.show', $item->id) }}" class="px-2.5 py-1.5 rounded-lg bg-[#FAF4EE] border border-[#E7D4C5] text-slate-700 font-semibold">Detail</a>
                  @if ($canPengajuan)
                    <a href="{{ route('inovasi.edit', $item->id) }}" class="px-2.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 font-semibold">Edit</a>
                  @endif
                  @if ($canKurasi)
                    <a href="{{ route('kurasi.show', $item->id) }}" class="px-3 py-1.5 rounded-lg bg-[#04786B] hover:bg-[#036257] text-white font-bold transition">Kurasi</a>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</section>

<!-- Riwayat Inovasi Lolos / Diproses -->
<section class="bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
  <div class="p-5 sm:p-6 border-b border-slate-100">
    <h2 class="text-base font-extrabold text-slate-900">Riwayat Usulan Terkurasi</h2>
    <p class="text-xs text-slate-500 mt-0.5">Daftar inovasi terbaru yang telah lolos P3M atau ditolak.</p>
  </div>
  @if ($riwayat->isEmpty())
    <div class="p-8 text-center text-xs text-slate-500">Belum ada riwayat kurasi.</div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-[#FCF9F6]">
            <th class="py-3.5 px-5">Judul Inovasi</th>
            <th class="py-3.5 px-4">HPP</th>
            <th class="py-3.5 px-4">Harga Jual</th>
            <th class="py-3.5 px-4">Status</th>
            <th class="py-3.5 px-5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach ($riwayat as $item)
            <tr class="hover:bg-[#FCF9F6] transition">
              <td class="py-3.5 px-5 font-bold text-slate-900">{{ $item->judul }}</td>
              <td class="py-3.5 px-4 text-slate-700 whitespace-nowrap">{{ $item->hpp_format }}</td>
              <td class="py-3.5 px-4 font-bold text-[#04786B] whitespace-nowrap">{{ $item->harga_jual ? $item->harga_format : 'Belum ditetapkan' }}</td>
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $item->status_kurasi === 'lolos_p3m' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                  {{ $item->status_label }}
                </span>
              </td>
              <td class="py-3.5 px-5 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <a href="{{ route('inovasi.show', $item->id) }}" class="px-2.5 py-1.5 rounded-lg bg-[#FAF4EE] border border-[#E7D4C5] text-slate-700 font-semibold">Detail</a>
                  @if ($canHpp && $item->status_kurasi === 'lolos_p3m')
                    <a href="{{ route('harga.form', $item->id) }}" class="px-2.5 py-1.5 rounded-lg bg-[#04786B] text-white font-bold">Tetapkan Harga</a>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</section>
@endsection

@push('scripts')
<script>
  function filterUsulanP3m(q) {
    const term = (q || '').toLowerCase().trim();
    document.querySelectorAll('.p3m-row').forEach(row => {
      row.style.display = !term || row.dataset.search.includes(term) ? '' : 'none';
    });
  }
</script>
@endpush
