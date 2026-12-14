@php
  $hargaLayout = auth()->user()?->isP3m()
      ? 'layouts.p3m'
      : (auth()->user()?->isRtpu()
          ? 'layouts.rtpu'
          : (auth()->user()?->isPimpinan() ? 'layouts.pimpinan' : 'layouts.app'));

  $fmt = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
  $margins = $sudahHarga->filter(fn ($i) => (float) $i->hpp > 0)
      ->map(fn ($i) => (((float) $i->harga_jual - (float) $i->hpp) / (float) $i->hpp) * 100);
  $avgMargin = $margins->isNotEmpty() ? number_format((float) $margins->avg(), 1) : '0.0';
@endphp
@extends($hargaLayout, ['activeMenu' => 'hpp', 'breadcrumb' => 'Penetapan HPP & Harga Jual'])

@section('title', 'Penetapan HPP & Harga Inovasi - PNJ Prime')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <div>
    <span class="px-2.5 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold uppercase">● {{ $belumHarga->count() }} Usulan Memerlukan Tindakan</span>
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">Penetapan HPP &amp; Harga Komersial</h1>
    <p class="text-xs text-slate-600 mt-1">Tetapkan HPP dan harga jual resmi untuk inovasi yang telah lolos kurasi sebelum dipublikasikan ke etalase PNJ Prime.</p>
  </div>
</div>

@if ($errors->any())
  <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
    @foreach ($errors->all() as $error)
      <p>&bull; {{ $error }}</p>
    @endforeach
  </div>
@endif

<!-- KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
  <div class="bg-white rounded-2xl p-5 border border-amber-200 shadow-2xs">
    <div class="text-[11px] font-semibold text-amber-700">Perlu Ditetapkan Harga</div>
    <div class="text-2xl font-extrabold text-amber-700 mt-1">{{ $belumHarga->count() }} Inovasi</div>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-emerald-200 shadow-2xs">
    <div class="text-[11px] font-semibold text-emerald-700">Sudah Ada Harga Resmi</div>
    <div class="text-2xl font-extrabold text-[#04786B] mt-1">{{ $sudahHarga->count() }} Inovasi</div>
  </div>
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
    <div class="text-[11px] font-semibold text-slate-500">Rata-rata Margin</div>
    <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $avgMargin }}%</div>
  </div>
</div>

<!-- Daftar Menunggu Penetapan Harga -->
<section class="space-y-4">
  <h2 class="text-base font-extrabold text-slate-900">Antrean Menunggu Penetapan Harga ({{ $belumHarga->count() }})</h2>

  @if ($belumHarga->isEmpty())
    <div class="bg-white rounded-2xl p-8 border border-[#F0E2D6] text-center text-xs text-slate-500">
      Semua inovasi yang lolos kurasi sudah memiliki harga jual resmi.
    </div>
  @else
    @foreach ($belumHarga as $item)
      <form action="{{ route('harga.tetapkan', $item->id) }}" method="POST"
            class="bg-white rounded-3xl p-6 border border-[#E7D4C5] shadow-2xs space-y-4">
        @csrf
        <div class="flex flex-wrap justify-between items-start gap-3">
          <div>
            <span class="px-2.5 py-0.5 rounded bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">{{ $item->tipe_label }} &bull; {{ $item->status_label }}</span>
            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 mt-1.5">{{ $item->judul }}</h3>
            <p class="text-[11px] text-slate-500">Pengaju: {{ $item->pengaju?->name ?? '-' }} &bull; Lolos kurasi {{ $item->dikurasi_pada?->translatedFormat('d M Y') ?? '-' }}</p>
          </div>
          <a href="{{ route('harga.form', $item->id) }}" class="px-3 py-1.5 rounded-xl bg-[#FAF4EE] border border-[#E7D4C5] text-[11px] font-bold text-slate-700 hover:text-[#04786B]">
            Detail Form &rarr;
          </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
          <div>
            <label class="block font-extrabold mb-1">HPP (Rp) <span class="text-rose-500">*</span></label>
            <input type="number" name="hpp" min="0" step="1000" required
                   value="{{ (int) ($item->hpp ?? 0) }}"
                   oninput="hitungRowMargin(this)"
                   class="hpp-input w-full px-4 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] font-extrabold focus:outline-none focus:border-[#04786B]" />
          </div>
          <div>
            <label class="block font-extrabold mb-1">Harga Jual Resmi (Rp) <span class="text-rose-500">*</span></label>
            <input type="number" name="harga_jual" min="0" step="1000" required
                   value="{{ (int) ($item->hpp ?? 0) }}"
                   oninput="hitungRowMargin(this)"
                   class="jual-input w-full px-4 py-2.5 rounded-xl bg-[#E6F4F1]/60 border border-[#04786B] font-extrabold focus:outline-none" />
            <div class="margin-text text-[10px] font-bold text-[#04786B] mt-1">Harga jual harus &ge; HPP</div>
          </div>
        </div>

        <div class="flex justify-end gap-2.5 text-xs">
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white font-extrabold transition shadow-xs">
            &#10003; Setujui &amp; Tetapkan Harga
          </button>
        </div>
      </form>
    @endforeach
  @endif
</section>

<!-- Daftar Sudah Ditetapkan Harga -->
<section class="bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
  <div class="p-5 sm:p-6 border-b border-slate-100">
    <h2 class="text-base font-extrabold text-slate-900">Riwayat Penetapan Harga ({{ $sudahHarga->count() }})</h2>
    <p class="text-xs text-slate-500 mt-0.5">Daftar inovasi yang sudah memiliki tarif resmi dan siap/sedang tayang di etalase.</p>
  </div>

  @if ($sudahHarga->isEmpty())
    <div class="p-8 text-center text-xs text-slate-500">Belum ada inovasi yang ditetapkan harganya.</div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-[#FCF9F6]">
            <th class="py-3.5 px-5">Judul Inovasi</th>
            <th class="py-3.5 px-4">HPP</th>
            <th class="py-3.5 px-4">Harga Jual</th>
            <th class="py-3.5 px-4">Etalase</th>
            <th class="py-3.5 px-5 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach ($sudahHarga as $item)
            <tr class="hover:bg-[#FCF9F6] transition">
              <td class="py-3.5 px-5">
                <div class="font-bold text-slate-900">{{ $item->judul }}</div>
                <div class="text-[10px] text-slate-400">Ditetapkan {{ $item->harga_ditetapkan_pada?->translatedFormat('d M Y') ?? '-' }}</div>
              </td>
              <td class="py-3.5 px-4 whitespace-nowrap">{{ $fmt($item->hpp) }}</td>
              <td class="py-3.5 px-4 font-extrabold text-[#04786B] whitespace-nowrap">{{ $fmt($item->harga_jual) }}</td>
              <td class="py-3.5 px-4 whitespace-nowrap">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $item->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                  {{ $item->is_published ? 'Tayang' : 'Draft' }}
                </span>
              </td>
              <td class="py-3.5 px-5 text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <a href="{{ route('harga.form', $item->id) }}" class="px-2.5 py-1.5 rounded-lg bg-[#FAF4EE] border border-[#E7D4C5] text-slate-700 font-semibold">
                    Ubah Harga
                  </a>
                  @if (\App\Support\RolePermissions::allows(auth()->user(), 'etalase'))
                    <a href="{{ route('rtpu.publikasi.index', ['inovasi_id' => $item->id]) }}" class="px-3 py-1.5 rounded-lg bg-[#04786B] text-white font-bold">
                      Publikasi
                    </a>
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
  function hitungRowMargin(el) {
    const form = el.closest('form');
    const h = Number(form.querySelector('.hpp-input').value) || 0;
    const j = Number(form.querySelector('.jual-input').value) || 0;
    const text = form.querySelector('.margin-text');
    if (h <= 0) { text.textContent = 'Masukkan nilai HPP'; return; }
    const pct = (((j - h) / h) * 100).toFixed(1);
    text.textContent = j >= h ? ('Estimasi margin: +' + pct + '%') : 'Harga jual harus >= HPP';
    text.className = 'margin-text text-[10px] font-bold mt-1 ' + (j >= h ? 'text-[#04786B]' : 'text-rose-600');
  }
</script>
@endpush
