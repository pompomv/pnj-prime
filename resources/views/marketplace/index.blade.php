@extends('layouts.app')

@section('title', 'Katalog Produk & Layanan - PNJ Prime')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-7">

  <!-- Page Header -->
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
      <span class="text-[10px] font-bold tracking-widest text-[#04786B] uppercase">
        Katalog Hilirisasi & Layanan Terakreditasi
      </span>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
        Katalog Inovasi & Layanan Pengujian PNJ
      </h1>
      <p class="text-xs text-slate-500 mt-1">
        Daftar resmi seluruh produk hilirisasi riset terapan, jasa laboratorium, dan kalibrasi terstandardisasi ISO/IEC 17025 langsung dari Politeknik Negeri Jakarta.
      </p>
    </div>

    <!-- ISO Badge Card -->
    <div class="bg-white rounded-xl px-4 py-3 border border-[#F0E2D6] shadow-2xs flex items-center gap-3 shrink-0 self-start md:self-auto">
      <div class="w-9 h-9 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
        <i data-lucide="shield-check" class="w-5 h-5"></i>
      </div>
      <div>
        <div class="text-xs font-bold text-slate-900">ISO/IEC 17025</div>
        <div class="text-[11px] text-slate-500">Terakreditasi KAN & Riset Terapan</div>
      </div>
    </div>
  </div>

  <!-- Search & Category Filter Box -->
  <div class="bg-white rounded-2xl p-4 sm:p-5 border border-[#F0E2D6] shadow-2xs space-y-4">
    <div class="flex flex-col md:flex-row gap-3">
      <!-- Search Input -->
      <div class="relative flex-1">
        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
          <i data-lucide="search" class="w-4 h-4"></i>
        </span>
        <input type="text" id="catalogSearch" value="{{ request('q') }}" onkeyup="filterCatalog()"
               placeholder="Cari kode modul, nama alat pengujian, nomor paten, atau laboratorium..."
               class="w-full pl-10 pr-4 py-2.5 text-xs bg-[#FAF6F2] border border-[#EFE0D3] rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] transition" />
      </div>

      <!-- Filter & Sort Controls -->
      <div class="flex items-center gap-2.5 shrink-0">
        <button type="button" onclick="resetCatalogFilter()"
                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
          <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-slate-500"></i>
          <span>Reset Filter</span>
        </button>

        <select id="catalogSort" onchange="sortCatalog()"
                class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#04786B]">
          <option value="popular">Urutan: Terpopuler</option>
          <option value="price-asc">Harga: Terendah</option>
          <option value="price-desc">Harga: Tertinggi</option>
        </select>
      </div>
    </div>

    <!-- Category Pills -->
    <div class="flex flex-wrap items-center gap-2 pt-1">
      <button type="button" data-cat-btn="all" onclick="setCategory('all', this)"
              class="cat-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#04786B] text-white transition">
        Semua Kategori ({{ $totalSemua ?? $items->total() }})
      </button>
      <button type="button" data-cat-btn="produk" onclick="setCategory('produk', this)"
              class="cat-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#FAF4EE] text-slate-600 hover:bg-[#F2E5D8] transition">
        Inovasi Riset & Paten ({{ $totalProduk ?? 0 }})
      </button>
      <button type="button" data-cat-btn="lab" onclick="setCategory('lab', this)"
              class="cat-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#FAF4EE] text-slate-600 hover:bg-[#F2E5D8] transition">
        Semua Layanan Lab ({{ $totalLab ?? 0 }})
      </button>
      <button type="button" data-cat-btn="pengujian" onclick="setCategory('pengujian', this)"
              class="cat-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#FAF4EE] text-slate-600 hover:bg-[#F2E5D8] transition">
        Pengujian Laboratorium ({{ $totalPengujian ?? 0 }})
      </button>
      <button type="button" data-cat-btn="kalibrasi" onclick="setCategory('kalibrasi', this)"
              class="cat-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#FAF4EE] text-slate-600 hover:bg-[#F2E5D8] transition">
        Kalibrasi Presisi ({{ $totalKalibrasi ?? 0 }})
      </button>
    </div>
  </div>

  <!-- PRODUCT & SERVICE GRID (LIVE POSTGRESQL DATABASE) -->
  <div id="catalogGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($items as $idx => $item)
      @php
        $isJasa = $item->tipe_item === 'jasa';
        $isKalibrasi = $isJasa && (str_contains(strtolower($item->judul), 'kalibrasi') || str_contains(strtolower($item->deskripsi ?? ''), 'kalibrasi'));
        $catKey = $isJasa ? ($isKalibrasi ? 'kalibrasi' : 'pengujian') : 'produk';
        $isPo = method_exists($item, 'isPreOrder') && $item->isPreOrder();
        $detailUrl = ($isJasa || $isPo)
          ? url('/detail-produk-po/' . $item->id)
          : url('/detail-produk/' . $item->id);
        $imgUrl = $item->url_foto_prototipe
          ?: ($isJasa
              ? 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=700&q=80'
              : 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=700&q=80');
        $badgeText = $isJasa ? ($isKalibrasi ? 'LAB KALIBRASI PRESISI' : 'LAYANAN PENGUJIAN LAB') : 'INOVASI RISET TERAPAN';
      @endphp
      <article data-category="{{ $catKey }}"
               data-price="{{ (int) ($item->harga_jual ?? 0) }}"
               data-order="{{ $idx }}"
               class="group catalog-card bg-white rounded-2xl overflow-hidden border border-[#F0E2D6] shadow-2xs hover:shadow-lg hover:-translate-y-1 hover:border-[#04786B]/40 transition duration-200 flex flex-col">

        <!-- Thumbnail -->
        <div class="relative h-44 bg-slate-200 overflow-hidden">
          <a href="{{ $detailUrl }}" class="block w-full h-full">
            <img src="{{ $imgUrl }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
          </a>

          <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-slate-900/75 backdrop-blur text-white text-[10px] font-bold tracking-wide pointer-events-none">
            {{ $badgeText }}
          </span>

          <button type="button" onclick="this.classList.toggle('text-[#04786B]')"
                  class="absolute top-3 right-3 w-7 h-7 rounded-lg bg-white/90 hover:bg-white text-slate-600 flex items-center justify-center shadow-2xs transition">
            <i data-lucide="bookmark" class="w-3.5 h-3.5"></i>
          </button>

          @if ($isJasa)
            <span class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-600/95 text-white text-[10px] font-semibold shadow-2xs pointer-events-none">
              <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
              Jadwal Tersedia
            </span>
          @elseif ($isPo)
            <span class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-600/95 text-white text-[10px] font-semibold shadow-2xs pointer-events-none">
              <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
              Pre-Order {{ $item->estimasi_preorder ? '(' . $item->estimasi_preorder . ')' : '' }}
            </span>
          @else
            <span class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-600/95 text-white text-[10px] font-semibold shadow-2xs pointer-events-none">
              <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
              Ready Stock ({{ $item->stok ?? 0 }} {{ $item->satuan ?: 'unit' }})
            </span>
          @endif
        </div>

        <!-- Body -->
        <div class="p-5 flex-1 flex flex-col justify-between">
          <div>
            <div class="flex items-center gap-1.5 text-[11px] text-slate-500">
              <i data-lucide="user-check" class="w-3.5 h-3.5 text-[#04786B]"></i>
              <span class="font-semibold text-slate-700">{{ $item->pengaju?->name ?? 'Peneliti PNJ' }}</span>
            </div>

            <a href="{{ $detailUrl }}" class="block mt-1.5">
              <h2 class="text-sm font-bold text-slate-900 group-hover:text-[#04786B] transition leading-snug">
                {{ $item->judul }}
              </h2>
            </a>

            <p class="text-xs text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">
              {{ $item->deskripsi_promosi ?: $item->deskripsi }}
            </p>
          </div>

          <!-- Footer Price & Action -->
          <div class="mt-4 pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2">
            <div>
              <div class="text-[10px] text-slate-400">{{ $isJasa ? 'Tarif Layanan BLU' : 'Harga Resmi BLU' }}</div>
              <div class="text-sm font-extrabold text-[#04786B]">
                {{ $item->harga_format }}
                @if ($isJasa)
                  <span class="text-[11px] font-normal text-slate-400">/ {{ $item->satuan ?: 'Sesi' }}</span>
                @endif
              </div>
            </div>

            <div class="flex items-center gap-1.5">
              <a href="{{ $detailUrl }}"
                 class="inline-flex items-center gap-1 px-2.5 py-2 rounded-lg border border-[#E7D4C5] bg-[#FAF4EE] hover:bg-[#F2E5D8] text-slate-700 font-semibold text-xs transition">
                <span>Detail</span>
              </a>
              <a href="{{ url('/checkout?inovasi_id=' . $item->id) }}"
                 class="inline-flex items-center gap-1.5 {{ $isPo ? 'bg-amber-600 hover:bg-amber-700' : 'bg-[#04786B] hover:bg-[#036257]' }} text-white font-semibold text-xs px-3 py-2 rounded-lg transition shadow-2xs">
                <i data-lucide="{{ $isJasa ? 'calendar-check' : ($isPo ? 'clock' : 'shopping-cart') }}" class="w-3.5 h-3.5"></i>
                <span>{{ $isJasa ? 'Booking' : ($isPo ? 'Pre-Order' : 'Tambah') }}</span>
              </a>
            </div>
          </div>
        </div>
      </article>
    @empty
      <div class="col-span-full bg-white rounded-2xl p-10 text-center border border-[#F0E2D6] text-xs text-slate-500">
        Belum ada produk atau layanan yang dipublikasikan di database.
      </div>
    @endforelse
  </div>

  <!-- Pagination Bar -->
  <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2 text-xs">
    <p class="text-slate-500">
      Menampilkan <strong id="visibleCount" class="text-slate-800">{{ $items->count() > 0 ? '1 - ' . $items->count() : '0' }}</strong> dari <strong class="text-slate-800">{{ $items->total() }}</strong> produk &amp; layanan di database
    </p>
    <div>
      {{ $items->links() }}
    </div>
  </div>

  <!-- Bottom CTA Banner -->
  <section class="rounded-2xl bg-gradient-to-r from-[#04786B] to-[#035C52] p-7 sm:p-9 text-white shadow-md space-y-4">
    <div class="text-[10px] font-bold tracking-widest uppercase text-emerald-200">
      Unit Layanan Strategis Politeknik Negeri Jakarta
    </div>
    <h2 class="text-xl sm:text-2xl font-extrabold max-w-xl">
      Memerlukan Pengujian Khusus atau Pengadaan Skala Institusi?
    </h2>
    <p class="text-xs sm:text-sm text-emerald-50/90 max-w-2xl leading-relaxed">
      Konsultasikan langsung kebutuhan riset terapan, kontrak pengujian laboratorium terintegrasi, kalibrasi berkala volume besar, atau lisensi paten inovasi bersama tim ahli kami.
    </p>
    <div class="flex flex-wrap items-center gap-3 pt-1">
      <a href="{{ url('/beranda#alur-transaksi') }}" class="inline-flex items-center gap-2 bg-white hover:bg-emerald-50 text-[#04786B] font-bold text-xs px-4 py-2.5 rounded-xl transition">
        <i data-lucide="headphones" class="w-4 h-4"></i>
        <span>Konsultasi Kemitraan</span>
      </a>
      <button type="button" onclick="alert('Katalog Lengkap PNJ Prime (PDF) sedang diunduh.')"
              class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 text-white border border-white/25 font-semibold text-xs px-4 py-2.5 rounded-xl transition">
        <i data-lucide="download" class="w-4 h-4"></i>
        <span>Unduh Katalog Lengkap (PDF)</span>
      </button>
    </div>
  </section>

</div>
@endsection

@push('scripts')
<script>
  let activeCategory = 'all';

  function setCategory(category, btn) {
    activeCategory = category;
    document.querySelectorAll('.cat-pill').forEach(el => {
      el.className = 'cat-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#FAF4EE] text-slate-600 hover:bg-[#F2E5D8] transition';
    });
    if (btn) {
      btn.className = 'cat-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#04786B] text-white transition';
    }
    filterCatalog();
  }

  function filterCatalog() {
    const query = document.getElementById('catalogSearch').value.toLowerCase();
    let shown = 0;

    document.querySelectorAll('.catalog-card').forEach(card => {
      const cat = card.getAttribute('data-category');
      const text = card.textContent.toLowerCase();
      const matchCat =
        activeCategory === 'all' ||
        (activeCategory === 'lab' && (cat === 'pengujian' || cat === 'kalibrasi')) ||
        cat === activeCategory;
      const matchSearch = text.includes(query);

      if (matchCat && matchSearch) {
        card.style.display = 'flex';
        shown++;
      } else {
        card.style.display = 'none';
      }
    });

    document.getElementById('visibleCount').textContent = shown > 0 ? `1 - ${shown}` : '0';
  }

  function sortCatalog() {
    const mode = document.getElementById('catalogSort').value;
    const grid = document.getElementById('catalogGrid');
    const cards = Array.from(grid.querySelectorAll('.catalog-card'));

    cards.sort((a, b) => {
      if (mode === 'price-asc') return Number(a.dataset.price) - Number(b.dataset.price);
      if (mode === 'price-desc') return Number(b.dataset.price) - Number(a.dataset.price);
      return Number(a.dataset.order) - Number(b.dataset.order);
    });

    cards.forEach(card => grid.appendChild(card));
  }

  function resetCatalogFilter() {
    document.getElementById('catalogSearch').value = '';
    document.getElementById('catalogSort').value = 'popular';
    sortCatalog();
    setCategory('all', document.querySelector('[data-cat-btn="all"]'));
  }

  document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(window.location.search);
    const kat = params.get('kategori') || '{{ ($mode ?? '') === 'lab' ? 'lab' : (($mode ?? '') === 'produk' ? 'produk' : '') }}';
    if (kat) {
      const targetBtn = document.querySelector(`[data-cat-btn="${kat}"]`);
      setCategory(kat, targetBtn);
    } else if (document.getElementById('catalogSearch').value) {
      filterCatalog();
    }
  });
</script>
@endpush