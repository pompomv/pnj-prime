@extends('layouts.rtpu', ['activeMenu' => 'publikasi', 'breadcrumb' => 'Sentra Publikasi Produk'])

@section('title', 'Publikasi Produk Riset ke Etalase Publik - PNJ Prime')

@section('content')
<div class="flex flex-wrap items-start justify-between gap-4">
  <div>
    <span class="px-3 py-1 rounded-full bg-[#04786B] text-white text-[11px] font-bold">&#10003; Disetujui Pimpinan (Siap Publikasi)</span>
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Publikasi Produk Riset ke Etalase Publik</h1>
    <p class="text-xs text-slate-600 mt-1">Kelola foto produk, video demo YouTube, narasi promosi, serta status tayang katalog publik PNJ Prime.</p>
  </div>

  @if ($kandidatPublikasi->isNotEmpty())
    <form action="{{ route('rtpu.publikasi.index') }}" method="GET" class="flex items-center gap-2">
      <select name="inovasi_id" onchange="this.form.submit()"
              class="px-3.5 py-2 rounded-xl bg-white border border-[#E7D4C5] text-xs font-bold text-slate-800 max-w-xs focus:outline-none focus:border-[#04786B]">
        @foreach ($kandidatPublikasi as $item)
          <option value="{{ $item->id }}" {{ $inovasi && $inovasi->id === $item->id ? 'selected' : '' }}>
            [{{ $item->is_published ? 'Tayang' : 'Draft' }}] {{ \Illuminate\Support\Str::limit($item->judul, 42) }}
          </option>
        @endforeach
      </select>
    </form>
  @endif
</div>

@if ($errors->any())
  <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
    @foreach ($errors->all() as $error)
      <p>&bull; {{ $error }}</p>
    @endforeach
  </div>
@endif

@if (! $inovasi)
  <div class="bg-white rounded-3xl p-10 border border-[#F0E2D6] text-center text-xs text-slate-500">
    Belum ada produk/layanan yang lolos kurasi P3M dan ditetapkan harganya oleh Pimpinan.
  </div>
@else
  @php
    $isJasa = $inovasi->tipe_item === 'jasa';
    $imgUrl = $inovasi->url_foto_prototipe ?: ($isJasa
        ? 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=700&q=80'
        : 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80');
    $detailPublicUrl = ($isJasa || $inovasi->isPreOrder())
        ? url('/detail-produk-po/' . $inovasi->id)
        : url('/detail-produk/' . $inovasi->id);
  @endphp

  <form action="{{ route('rtpu.publikasi.simpan', $inovasi->id) }}" method="POST" enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    @csrf

    <!-- KIRI: Preview Media, Detail Teknis & Form Promosi -->
    <div class="lg:col-span-8 space-y-6">

      <!-- Ringkasan Inovasi Terpilih -->
      <div class="bg-white rounded-3xl p-6 border border-[#F0E2D6] space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <span class="text-sm font-extrabold text-slate-900">Dasar Inovasi Terpilih</span>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $inovasi->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
              {{ $inovasi->is_published ? 'Tayang di Etalase' : 'Draft (Belum Tayang)' }}
            </span>
          </div>
          <span class="px-2.5 py-0.5 rounded bg-[#04786B] text-white text-[10px] font-extrabold">{{ $inovasi->tipe_label }}</span>
        </div>

        <div class="flex flex-wrap justify-between items-center gap-3">
          <div>
            <div class="text-sm font-extrabold text-slate-900">{{ $inovasi->judul }}</div>
            <div class="text-[11px] text-slate-500 mt-0.5">
              Pengaju: {{ $inovasi->pengaju?->name ?? '-' }}
              @if ($inovasi->kurator) &bull; Kurator: {{ $inovasi->kurator->name }} @endif
            </div>
          </div>
          <div class="px-4 py-2 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] text-xs">
            Harga Disetujui: <strong class="text-[#04786B]">{{ $inovasi->harga_format }}</strong>
          </div>
        </div>

        @if ($inovasi->deskripsi)
          <div class="pt-3 border-t border-slate-100 text-xs text-slate-600 leading-relaxed">
            <span class="font-bold text-slate-700 block mb-1">Deskripsi Teknis Inovasi:</span>
            {{ $inovasi->deskripsi }}
          </div>
        @endif
      </div>

      <!-- Gambar & Video Demo Produk -->
      <div class="bg-white rounded-3xl p-6 border border-[#F0E2D6] space-y-5">
        <div class="text-sm font-extrabold text-slate-900">Media Visual Produk (Gambar &amp; Video YouTube)</div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
          <!-- Foto Produk -->
          <div class="space-y-2.5">
            <label class="block text-xs font-extrabold text-slate-700">Foto Produk / Prototipe</label>
            <div class="aspect-video rounded-2xl overflow-hidden bg-slate-100 border border-[#E7D4C5]">
              <img src="{{ $imgUrl }}" alt="{{ $inovasi->judul }}" class="w-full h-full object-cover">
            </div>
            <input type="file" name="foto_prototipe" accept="image/*"
                   class="w-full text-[11px] text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#E6F4F1] file:text-[#04786B] file:font-bold hover:file:bg-[#d3ebe5]" />
            <p class="text-[10px] text-slate-400">Kosongkan jika tetap menggunakan foto saat ini (Maks. 4MB).</p>
          </div>

          <!-- Video Demo YouTube -->
          <div class="space-y-2.5">
            <label for="url_video_youtube" class="block text-xs font-extrabold text-slate-700">Video Demo Produk (YouTube)</label>
            @if ($inovasi->youtube_embed_url)
              <div class="aspect-video rounded-2xl overflow-hidden bg-slate-900 border border-[#E7D4C5]">
                <iframe src="{{ $inovasi->youtube_embed_url }}" title="Video Demo" class="w-full h-full" allowfullscreen></iframe>
              </div>
            @else
              <div class="aspect-video rounded-2xl bg-[#FCF6F0] border border-dashed border-[#DFC7B6] flex flex-col items-center justify-center text-center p-4 text-[11px] text-slate-400">
                <i data-lucide="youtube" class="w-7 h-7 text-rose-400 mb-1"></i>
                <span>Belum ada video demo YouTube tertaut</span>
              </div>
            @endif
            <input type="url" id="url_video_youtube" name="url_video_youtube"
                   value="{{ old('url_video_youtube', $inovasi->video_youtube) }}"
                   placeholder="https://www.youtube.com/watch?v=..."
                   class="w-full px-3.5 py-2 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs focus:outline-none focus:border-[#04786B]" />
          </div>
        </div>
      </div>

      <!-- Kelengkapan Deskripsi Promosi & Ketersediaan -->
      <div class="bg-white rounded-3xl p-6 border border-[#F0E2D6] space-y-4">
        <div class="text-sm font-extrabold text-slate-900">Kelengkapan Deskripsi Promosi &amp; Stok</div>

        <div>
          <label for="judul" class="block text-xs font-extrabold mb-1">Judul Komersial di Etalase</label>
          <input type="text" id="judul" name="judul" value="{{ old('judul', $inovasi->judul) }}" required
                 class="w-full px-4 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs font-semibold focus:outline-none focus:border-[#04786B]" />
        </div>

        <div>
          <label for="deskripsi_promosi" class="block text-xs font-extrabold mb-1">Narasi Promosi &amp; Manfaat Produk</label>
          <textarea id="deskripsi_promosi" name="deskripsi_promosi" rows="4"
                    placeholder="Tuliskan keunggulan utama, spesifikasi ringkas, dan manfaat bagi industri/masyarakat..."
                    class="w-full px-4 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs focus:outline-none focus:border-[#04786B]">{{ old('deskripsi_promosi', $inovasi->deskripsi_promosi ?: $inovasi->deskripsi) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label for="status_ketersediaan" class="block text-xs font-extrabold mb-1">Skema Ketersediaan</label>
            <select id="status_ketersediaan" name="status_ketersediaan"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs font-bold focus:outline-none focus:border-[#04786B]">
              <option value="tersedia" {{ old('status_ketersediaan', $inovasi->status_ketersediaan) === 'tersedia' ? 'selected' : '' }}>Ready Stock / Tersedia</option>
              <option value="pre_order" {{ old('status_ketersediaan', $inovasi->status_ketersediaan) === 'pre_order' ? 'selected' : '' }}>Pre-Order (PO)</option>
            </select>
          </div>
          <div>
            <label for="stok" class="block text-xs font-extrabold mb-1">Stok ({{ $inovasi->satuan ?: 'Unit' }})</label>
            <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', $inovasi->stok ?? 0) }}"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs font-bold focus:outline-none focus:border-[#04786B]" />
          </div>
          <div>
            <label for="estimasi_preorder" class="block text-xs font-extrabold mb-1">Estimasi Pre-Order / Kirim</label>
            <input type="text" id="estimasi_preorder" name="estimasi_preorder"
                   value="{{ old('estimasi_preorder', $inovasi->estimasi_preorder) }}"
                   placeholder="Contoh: 14 hari kerja"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs font-bold focus:outline-none focus:border-[#04786B]" />
          </div>
        </div>
      </div>
    </div>

    <!-- KANAN: Harga Jual & Aksi Publikasi -->
    <div class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
      <div class="bg-white rounded-3xl p-6 border border-[#F0E2D6] space-y-3 text-xs">
        <div class="text-sm font-extrabold">Informasi Tarif BLU Resmi</div>
        <div class="flex justify-between"><span class="text-slate-500">HPP Produksi</span><strong>{{ $inovasi->hpp_format }}</strong></div>
        <div class="flex justify-between"><span class="text-slate-500">Satuan</span><strong>{{ $inovasi->satuan ?: 'Unit / Sesi' }}</strong></div>
        <div class="p-4 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3] flex items-center justify-between gap-2">
          <div>
            <div class="text-[9px] font-extrabold uppercase text-slate-500">Harga Jual Etalase</div>
            <div class="text-xl font-extrabold text-[#04786B]">{{ $inovasi->harga_format }}</div>
          </div>
          <span class="px-2.5 py-1 rounded-lg bg-[#04786B] text-white text-[10px] font-extrabold">Katalog Resmi</span>
        </div>
      </div>

      <div class="bg-white rounded-3xl p-5 border border-[#F0E2D6] space-y-2.5">
        <button type="submit" name="is_published" value="1"
                class="w-full py-3 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold transition shadow-xs">
          Publikasikan ke Marketplace Publik
        </button>
        <button type="submit" name="is_published" value="0"
                class="w-full py-2.5 rounded-xl bg-[#FCF6F0] hover:bg-[#F3E6DA] border border-[#E7D4C5] text-xs font-bold transition">
          Simpan Sebagai Draft
        </button>
        @if ($inovasi->is_published)
          <a href="{{ $detailPublicUrl }}" target="_blank"
             class="block w-full text-center py-2.5 rounded-xl bg-[#E6F4F1] text-[#04786B] text-xs font-bold hover:bg-[#d4ebe5] transition">
            Lihat di Etalase Publik &rarr;
          </a>
        @endif
      </div>
    </div>
  </form>
@endif
@endsection
