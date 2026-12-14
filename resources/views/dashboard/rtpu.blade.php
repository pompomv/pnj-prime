@extends('layouts.rtpu', ['activeMenu' => 'inventaris', 'breadcrumb' => 'Inventaris Produk'])

@section('title', 'Manajemen Inventaris Produk - Admin RTPU PNJ Prime')

@section('content')
@php
  $fmt = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
  $semuaInventaris = $siapPublikasi->concat($sudahPublikasi)->values();
  $stokKritisCount = $semuaInventaris
      ->where('tipe_item', 'produk_fisik')
      ->filter(fn ($i) => ($i->stok ?? 0) <= 2)
      ->count();
@endphp

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
  <div>
    <div class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-[#04786B]">
      <span class="w-2 h-2 rounded-full bg-[#04786B]"></span>Sentra Inovasi Vokasi PNJ
    </div>
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Manajemen Inventaris Produk &amp; Layanan</h1>
    <p class="text-xs text-slate-600 mt-1">Kelola ketersediaan stok, tarif resmi BLU, dan status publikasi inovasi riset komersial PNJ dari PostgreSQL.</p>
  </div>
  <div class="flex flex-wrap items-center gap-2 shrink-0">
    <a href="{{ route('rtpu.tambah-produk') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold shadow-xs transition">
      <i data-lucide="plus-circle" class="w-4 h-4"></i>
      <span>Siap Terbit ({{ $siapPublikasi->count() }})</span>
    </a>
  </div>
</div>

<!-- 4 KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-slate-400">Total Portofolio</div>
    <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $semuaInventaris->count() }} <span class="text-xs font-semibold text-slate-500">Item</span></div>
    <p class="text-[10px] text-slate-400 mt-1">Lolos kurasi &amp; sudah ada tarif BLU</p>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-slate-400">Tayang di Etalase</div>
    <div class="text-3xl font-extrabold text-[#04786B] mt-2">{{ $sudahPublikasi->count() }} <span class="text-xs font-semibold text-slate-500">Item</span></div>
    <p class="text-[10px] text-[#04786B] font-semibold mt-1">Aktif di katalog publik</p>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-slate-400">Siap Publikasi (Draft)</div>
    <div class="text-3xl font-extrabold text-amber-600 mt-2">{{ $siapPublikasi->count() }} <span class="text-xs font-semibold text-slate-500">Item</span></div>
    <p class="text-[10px] text-slate-500 mt-1">Menunggu publikasi ke katalog</p>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
    <div class="text-[10px] font-extrabold uppercase text-slate-400">Stok Menipis / PO</div>
    <div class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stokKritisCount }} <span class="text-xs font-semibold text-slate-500">Produk</span></div>
    <p class="text-[10px] text-slate-400 mt-1">Stok fisik &le; 2 unit</p>
  </div>
</div>

<!-- Tabel Inventaris -->
<section class="bg-white rounded-3xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
  <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
    <div>
      <h2 class="text-base font-extrabold text-slate-900">Daftar Produk &amp; Layanan Terdaftar</h2>
      <p class="text-xs text-slate-500 mt-0.5">Menampilkan seluruh item yang siap dipublikasi maupun sudah tayang.</p>
    </div>
    <input type="text" onkeyup="filterInventaris(this.value)" placeholder="Cari judul atau pengaju..."
           class="w-60 px-3.5 py-2 rounded-xl bg-[#FAF4EE] border border-[#E7D4C5] text-xs focus:outline-none focus:border-[#04786B]" />
  </div>

  @if ($semuaInventaris->isEmpty())
    <div class="p-10 text-center text-xs text-slate-500">
      Belum ada produk atau layanan yang lolos kurasi dan ditetapkan harganya.
    </div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-[#FCF3EB] border-b border-[#EFE0D3] text-[10px] font-extrabold uppercase text-[#04786B]">
            <th class="py-3.5 px-6">Nama Produk / Layanan</th>
            <th class="py-3.5 px-4">Tipe</th>
            <th class="py-3.5 px-4">Ketersediaan &amp; Stok</th>
            <th class="py-3.5 px-4">Harga Jual BLU</th>
            <th class="py-3.5 px-4">Etalase</th>
            <th class="py-3.5 px-6 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach ($semuaInventaris as $item)
            @php
              $isJasa = $item->tipe_item === 'jasa';
              $isPo   = $item->isPreOrder();
              $stokCls = match (true) {
                $isJasa                => 'bg-[#E6F4F1] text-[#04786B]',
                $isPo                  => 'bg-amber-50 text-amber-800',
                ($item->stok ?? 0) <= 2 => 'bg-amber-50 text-amber-800',
                default                => 'bg-[#E6F4F1] text-[#04786B]',
              };
            @endphp
            <tr class="inv-row hover:bg-[#FCF9F6]">
              <td class="py-4 px-6">
                <div class="font-extrabold text-slate-900">{{ $item->judul }}</div>
                <div class="text-[10px] text-slate-500 mt-0.5">Pengaju: {{ $item->pengaju?->name ?? '-' }}</div>
              </td>
              <td class="py-4 px-4 whitespace-nowrap">
                <span class="px-3 py-1 rounded-xl bg-[#FCF3EB] font-bold">{{ $item->tipe_label }}</span>
              </td>
              <td class="py-4 px-4 whitespace-nowrap">
                <span class="px-3 py-1 rounded-full {{ $stokCls }} text-[10px] font-extrabold">
                  @if ($isJasa)
                    Jadwal Tersedia
                  @elseif ($isPo)
                    Pre-Order{{ $item->estimasi_preorder ? ' (' . $item->estimasi_preorder . ')' : '' }}
                  @else
                    Tersedia ({{ $item->stok ?? 0 }} {{ $item->satuan ?: 'Unit' }})
                  @endif
                </span>
              </td>
              <td class="py-4 px-4 font-extrabold text-slate-900 whitespace-nowrap">{{ $fmt($item->harga_jual) }}</td>
              <td class="py-4 px-4 whitespace-nowrap">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $item->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                  {{ $item->is_published ? 'Tayang' : 'Draft' }}
                </span>
              </td>
              <td class="py-4 px-6 text-right whitespace-nowrap">
                <a href="{{ route('rtpu.publikasi.index', ['inovasi_id' => $item->id]) }}"
                   class="px-3 py-1.5 rounded-xl bg-[#FCF3EB] hover:bg-[#F2E4D7] text-[#04786B] font-bold transition">
                  {{ $item->is_published ? 'Kelola' : 'Publikasi' }}
                </a>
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
  function filterInventaris(q) {
    const term = (q || '').toLowerCase();
    document.querySelectorAll('.inv-row').forEach(r => {
      r.style.display = r.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
  }
</script>
@endpush
