{{--
  Tombol aksi beli untuk halaman detail produk.
  Params:
    $inovasi  : model Inovasi (boleh null untuk tampilan demo)
    $qtyExpr  : ekspresi JS yang mengembalikan jumlah (mis. 'readyQty')
    $beliLabel: label tombol beli langsung
    $beliIcon : ikon lucide tombol beli
--}}
@php
  $hasModel  = isset($inovasi) && is_object($inovasi) && ! empty($inovasi->id);
  $qtyExpr   = $qtyExpr ?? '1';
  $beliLabel = $beliLabel ?? 'Beli Langsung Sekarang';
  $beliIcon  = $beliIcon ?? 'zap';
@endphp

@if (! $hasModel)
  <a href="{{ url('/katalog') }}"
     class="w-full py-3 px-4 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-sm transition">
    <i data-lucide="store" class="w-4 h-4"></i>
    <span>Lihat Katalog</span>
  </a>
@else
  @auth
    <form action="{{ route('keranjang.store') }}" method="POST" class="space-y-2.5"
          onsubmit="this.querySelector('[name=kuantitas]').value = Math.max(1, Number({{ $qtyExpr }}) || 1)">
      @csrf
      <input type="hidden" name="inovasi_id" value="{{ $inovasi->id }}">
      <input type="hidden" name="kuantitas" value="1">

      <button type="submit" name="aksi" value="beli"
              class="w-full py-3 px-4 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-sm transition">
        <i data-lucide="{{ $beliIcon }}" class="w-4 h-4"></i>
        <span>{{ $beliLabel }}</span>
      </button>

      <button type="submit" name="aksi" value="keranjang"
              class="w-full py-2.5 px-4 rounded-xl bg-white hover:bg-[#FAF6F2] text-[#04786B] border border-[#04786B] font-bold text-xs flex items-center justify-center gap-2 transition">
        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
        <span>Tambah ke Keranjang</span>
      </button>
    </form>

    @if (session('cart_added'))
      <a href="{{ route('keranjang.index') }}"
         class="w-full py-2 px-4 rounded-xl bg-[#E6F4F1] text-[#04786B] font-bold text-[11px] flex items-center justify-center gap-1.5 hover:bg-[#d6eee8] transition">
        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
        Item masuk keranjang — Lihat Keranjang
      </a>
    @endif
  @else
    <div class="space-y-2.5">
      <a href="{{ route('checkout.index', ['inovasi_id' => $inovasi->id]) }}"
         class="w-full py-3 px-4 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-sm transition">
        <i data-lucide="{{ $beliIcon }}" class="w-4 h-4"></i>
        <span>{{ $beliLabel }}</span>
      </a>
      <a href="{{ route('login', ['next' => url()->current()]) }}"
         class="w-full py-2.5 px-4 rounded-xl bg-white hover:bg-[#FAF6F2] text-[#04786B] border border-[#04786B] font-bold text-xs flex items-center justify-center gap-2 transition">
        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
        <span>Tambah ke Keranjang</span>
      </a>
      <p class="text-[10px] text-slate-500 text-center">
        <i data-lucide="lock" class="w-3 h-3 inline -mt-0.5"></i>
        Perlu <a href="{{ route('login', ['next' => url()->current()]) }}" class="font-bold text-[#04786B] hover:underline">masuk</a>
        atau <a href="{{ route('register') }}" class="font-bold text-[#04786B] hover:underline">daftar</a> untuk berbelanja.
      </p>
    </div>
  @endauth
@endif
