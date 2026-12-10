@extends('layouts.app')

@section('title', 'Keranjang Belanja - PNJ Prime')

@section('content')
@php
  $fmt = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 space-y-6">

  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
    <div>
      <nav class="flex items-center gap-1.5 text-[11px] text-slate-400 mb-1">
        <a href="{{ url('/beranda') }}" class="hover:text-[#04786B]">Beranda</a>
        <span>&gt;</span>
        <a href="{{ url('/katalog') }}" class="hover:text-[#04786B]">Katalog</a>
        <span>&gt;</span>
        <span class="text-slate-600 font-semibold">Keranjang</span>
      </nav>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Keranjang Belanja</h1>
      <p class="text-xs text-slate-500 mt-1">
        Pilih produk inovasi dan layanan lab yang ingin dibayar, lalu lanjutkan ke checkout.
      </p>
    </div>
    <a href="{{ url('/katalog') }}"
       class="inline-flex items-center gap-1.5 self-start sm:self-auto px-4 py-2 rounded-full bg-white border border-[#E7D4C5] text-xs font-bold text-slate-700 hover:text-[#04786B] hover:border-[#04786B]/40 transition">
      <i data-lucide="plus" class="w-3.5 h-3.5"></i>
      Tambah Item Lain
    </a>
  </div>

  @if ($items->isEmpty())
    <section class="bg-white rounded-3xl border border-[#F0E2D6] p-10 text-center">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center mb-4">
        <i data-lucide="shopping-cart" class="w-7 h-7"></i>
      </div>
      <h2 class="text-base font-extrabold text-slate-900">Keranjang Anda masih kosong</h2>
      <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
        Jelajahi katalog produk riset terapan dan layanan pengujian laboratorium PNJ, lalu tambahkan ke keranjang.
      </p>
      <div class="mt-5 flex flex-wrap justify-center gap-2">
        <a href="{{ url('/katalog') }}" class="px-5 py-2.5 rounded-full bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold transition">Lihat Katalog Produk</a>
        <a href="{{ url('/katalog?kategori=lab') }}" class="px-5 py-2.5 rounded-full bg-[#FAF4EE] border border-[#E7D4C5] text-xs font-bold text-slate-700 hover:text-[#04786B] transition">Layanan Lab</a>
      </div>
    </section>
  @else
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

      <!-- Daftar Item -->
      <section class="lg:col-span-8 bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs">
        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
          <label class="inline-flex items-center gap-2.5 cursor-pointer select-none text-xs font-bold text-slate-700">
            <input type="checkbox" id="selectAll" checked onchange="toggleAll(this.checked)"
                   class="w-4 h-4 rounded border-slate-300 text-[#04786B] focus:ring-[#04786B]" />
            Pilih Semua ({{ $items->count() }} item)
          </label>
          <span class="text-[11px] text-slate-400">Total {{ $totalQty }} unit/sesi</span>
        </div>

        <div class="divide-y divide-slate-100">
          @foreach ($items as $row)
            @php
              $inv     = $row->inovasi;
              $isJasa  = $inv->tipe_item === 'jasa';
              $isPo    = $inv->isPreOrder();
              $detail  = ($isJasa || $isPo) ? url('/detail-produk-po/' . $inv->id) : url('/detail-produk/' . $inv->id);
              $img     = $inv->url_foto_prototipe ?: ($isJasa
                          ? 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=300&q=80'
                          : 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=300&q=80');
            @endphp
            <div class="cart-row p-4 sm:p-5 flex gap-4" data-price="{{ (float) $inv->harga_jual }}" data-qty="{{ $row->kuantitas }}">
              <input type="checkbox" name="pilih[]" value="{{ $row->id }}" form="cartCheckoutForm" checked
                     onchange="recalc()"
                     class="cart-check mt-6 w-4 h-4 rounded border-slate-300 text-[#04786B] focus:ring-[#04786B] shrink-0" />

              <a href="{{ $detail }}" class="shrink-0">
                <img src="{{ $img }}" alt="{{ $inv->judul }}" class="w-20 h-20 rounded-xl object-cover border border-slate-200" />
              </a>

              <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-1.5">
                  <span class="text-[10px] font-bold uppercase tracking-wide {{ $isJasa ? 'text-[#8C5828]' : 'text-[#04786B]' }}">
                    {{ $isJasa ? 'Layanan Lab' : 'Produk Inovasi' }}
                  </span>
                  @if ($isPo && ! $isJasa)
                    <span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[9px] font-bold">PRE-ORDER{{ $inv->estimasi_preorder ? ' • ' . $inv->estimasi_preorder : '' }}</span>
                  @elseif (! $isJasa)
                    <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[9px] font-bold">READY STOCK</span>
                  @endif
                </div>
                <a href="{{ $detail }}" class="block text-sm font-bold text-slate-900 mt-0.5 hover:text-[#04786B] line-clamp-2">{{ $inv->judul }}</a>
                <div class="text-[11px] text-slate-500 mt-0.5">{{ $fmt($inv->harga_jual) }} / {{ $inv->satuan ?: ($isJasa ? 'Sesi' : 'Unit') }}</div>

                <div class="mt-3 flex flex-wrap items-center gap-3">
                  <form action="{{ route('keranjang.update', $row->id) }}" method="POST" class="inline-flex items-center rounded-xl border border-slate-200 bg-[#FAF6F2]">
                    @csrf
                    @method('PATCH')
                    <button type="submit" name="kuantitas" value="{{ max(1, $row->kuantitas - 1) }}" class="w-8 h-8 font-bold text-slate-700 hover:text-[#04786B] disabled:opacity-40" {{ $row->kuantitas <= 1 ? 'disabled' : '' }} aria-label="Kurangi">-</button>
                    <span class="w-9 text-center text-xs font-extrabold text-slate-900">{{ $row->kuantitas }}</span>
                    <button type="submit" name="kuantitas" value="{{ min(100, $row->kuantitas + 1) }}" class="w-8 h-8 font-bold text-slate-700 hover:text-[#04786B]" aria-label="Tambah">+</button>
                  </form>

                  <form action="{{ route('keranjang.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus item ini dari keranjang?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-400 hover:text-rose-600 transition">
                      <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                    </button>
                  </form>
                </div>
              </div>

              <div class="text-right shrink-0">
                <div class="text-[10px] text-slate-400">Subtotal</div>
                <div class="text-sm font-extrabold text-slate-900">{{ $fmt($row->subtotal) }}</div>
              </div>
            </div>
          @endforeach
        </div>
      </section>

      <!-- Ringkasan -->
      <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-4">
        <form id="cartCheckoutForm" action="{{ route('checkout.index') }}" method="GET"
              class="bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs p-5 sm:p-6 space-y-4">
          <h2 class="text-sm font-bold text-slate-900">Ringkasan Belanja</h2>

          <div class="space-y-2 text-xs">
            <div class="flex justify-between text-slate-600">
              <span>Item dipilih</span>
              <span id="selCount" class="font-semibold text-slate-900">{{ $items->count() }} item</span>
            </div>
            <div class="flex justify-between text-slate-600">
              <span>Subtotal</span>
              <span id="selSubtotal" class="font-semibold text-slate-900">{{ $fmt($subtotal) }}</span>
            </div>
            <div class="flex justify-between text-slate-600">
              <span>Biaya admin BLU</span>
              <span class="font-semibold text-slate-900">{{ $fmt(\App\Http\Controllers\PesananController::BIAYA_ADMIN) }}</span>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs font-bold text-slate-700">Estimasi Total</span>
            <span id="selTotal" class="text-xl font-extrabold text-[#04786B]">{{ $fmt($subtotal + \App\Http\Controllers\PesananController::BIAYA_ADMIN) }}</span>
          </div>

          <button type="submit" id="checkoutBtn"
                  class="w-full py-3 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-sm font-bold flex items-center justify-center gap-2 shadow-sm transition disabled:opacity-50 disabled:cursor-not-allowed">
            <span>Lanjut ke Checkout</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </button>
          <p class="text-[10px] text-slate-400 text-center">Pembayaran via transfer ke Rekening Resmi BLU PNJ.</p>
        </form>
      </aside>
    </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
  const BIAYA_ADMIN = {{ (float) \App\Http\Controllers\PesananController::BIAYA_ADMIN }};
  const rupiah = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

  function toggleAll(checked) {
    document.querySelectorAll('.cart-check').forEach(cb => cb.checked = checked);
    recalc();
  }

  function recalc() {
    let count = 0, subtotal = 0;
    const checks = document.querySelectorAll('.cart-check');
    checks.forEach(cb => {
      if (!cb.checked) return;
      const row = cb.closest('.cart-row');
      count++;
      subtotal += Number(row.dataset.price) * Number(row.dataset.qty);
    });
    document.getElementById('selCount').textContent = count + ' item';
    document.getElementById('selSubtotal').textContent = rupiah(subtotal);
    document.getElementById('selTotal').textContent = rupiah(count ? subtotal + BIAYA_ADMIN : 0);
    document.getElementById('checkoutBtn').disabled = count === 0;
    const all = document.getElementById('selectAll');
    if (all) all.checked = count === checks.length;
  }
</script>
@endpush
