@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $transaksi->nomor_order . ' - PNJ Prime')

@section('content')
@php
  $fmt = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
  $hasBukti = ! empty($transaksi->url_bukti_pembayaran);
  $statusBadge = match (true) {
    $transaksi->status_pembayaran === 'lunas'                           => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500', 'Lunas'],
    $transaksi->status_pembayaran === 'menunggu_pembayaran' && $hasBukti => ['bg-[#E6F4F1] text-[#04786B] border-[#B7DFD8]', 'bg-[#04786B]', 'Menunggu Verifikasi RTPU'],
    $transaksi->status_pembayaran === 'menunggu_pembayaran'             => ['bg-amber-50 text-amber-700 border-amber-200', 'bg-amber-500', 'Menunggu Pembayaran'],
    $transaksi->status_pembayaran === 'gagal'                           => ['bg-rose-50 text-rose-700 border-rose-200', 'bg-rose-500', 'Gagal'],
    default                                                             => ['bg-slate-100 text-slate-600 border-slate-200', 'bg-slate-400', ucfirst(str_replace('_', ' ', $transaksi->status_pembayaran))],
  };
  $rekBank = $transaksi->rekeningBlu?->nama_bank ?? 'Bank Mandiri';
  $rekNo   = $transaksi->rekeningBlu?->nomor_rekening ?? '1234567890';
  $rekNama = $transaksi->rekeningBlu?->nama_rekening ?? 'Rekening Penerimaan BPO PNJ BLU';
  $pembeli = $transaksi->pembeli;
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 space-y-6">

  <!-- Header & Actions -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
    <div>
      <nav class="flex items-center gap-1.5 text-[11px] text-slate-400 mb-1">
        <a href="{{ url('/beranda') }}" class="hover:text-[#04786B]">Beranda</a>
        <span>&gt;</span>
        <a href="{{ route('pesanan.index') }}" class="hover:text-[#04786B]">Riwayat Pesanan</a>
        <span>&gt;</span>
        <span class="text-slate-600 font-semibold">#{{ $transaksi->nomor_order }}</span>
      </nav>
      <div class="flex flex-wrap items-center gap-3">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Detail Pesanan</h1>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-bold {{ $statusBadge[0] }}">
          <span class="w-2 h-2 rounded-full {{ $statusBadge[1] }}"></span>
          {{ $statusBadge[2] }}
        </span>
      </div>
      <p class="text-xs text-slate-500 mt-1">
        Nomor Order <span class="font-mono font-bold text-slate-700">#{{ $transaksi->nomor_order }}</span>
        &bull; Dibuat {{ $transaksi->created_at?->translatedFormat('d M Y, H:i') ?? '-' }} WIB
      </p>
    </div>

    <div class="flex items-center gap-2">
      <a href="{{ route('pesanan.index') }}"
         class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white border border-[#E7D4C5] text-xs font-bold text-slate-700 hover:text-[#04786B] transition">
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
        Kembali
      </a>
      <button type="button" onclick="window.print()"
              class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-bold shadow-xs transition">
        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
        Cetak Invoice
      </button>
    </div>
  </div>

  @if ($errors->any())
    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
      @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
      @endforeach
    </div>
  @endif

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- KIRI: Daftar Item & Rincian Biaya -->
    <div class="lg:col-span-7 space-y-5">

      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
          <h2 class="text-base font-bold text-slate-900">Rincian Item Pesanan</h2>
          <span class="px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B] text-[11px] font-bold">
            {{ $transaksi->items->count() }} Item
          </span>
        </div>

        <div class="space-y-3">
          @foreach ($transaksi->items as $item)
            @php
              $inv    = $item->inovasi;
              $isJasa = $item->tipe_item === 'jasa';
              $img    = $inv?->url_foto_prototipe ?: ($isJasa
                          ? 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=240&q=80'
                          : 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=240&q=80');
              $detailUrl = $inv ? (($isJasa || $inv->isPreOrder()) ? url('/detail-produk-po/' . $inv->id) : url('/detail-produk/' . $inv->id)) : null;
            @endphp
            <div class="p-4 rounded-xl bg-[#FCF9F6] border border-[#F2E5DA] space-y-3">
              <div class="flex items-start gap-4">
                <img src="{{ $img }}" alt="{{ $item->judul_saat_transaksi }}" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-slate-200" />
                <div class="flex-1 min-w-0">
                  <div class="text-[10px] font-bold uppercase tracking-wide {{ $isJasa ? 'text-[#8C5828]' : 'text-[#04786B]' }}">
                    {{ $isJasa ? 'Layanan Jasa Lab' : 'Produk Inovasi' }}
                  </div>
                  @if ($detailUrl)
                    <a href="{{ $detailUrl }}" class="block text-sm font-bold text-slate-900 mt-0.5 hover:text-[#04786B]">{{ $item->judul_saat_transaksi }}</a>
                  @else
                    <h3 class="text-sm font-bold text-slate-900 mt-0.5">{{ $item->judul_saat_transaksi }}</h3>
                  @endif
                  <div class="text-[11px] text-slate-500 mt-1">
                    {{ $item->kuantitas }} &times; {{ $fmt($item->harga_saat_transaksi) }}
                  </div>
                </div>
                <div class="text-right shrink-0">
                  <div class="text-sm font-extrabold text-slate-900">{{ $fmt($item->subtotal) }}</div>
                </div>
              </div>

              @if ($isJasa && $item->jadwal)
                <div class="pt-2.5 border-t border-[#EFE0D3] flex flex-wrap items-center justify-between gap-2 text-[11px]">
                  <span class="inline-flex items-center gap-1.5 text-slate-600 font-semibold">
                    <i data-lucide="calendar-clock" class="w-3.5 h-3.5 text-[#04786B]"></i>
                    Jadwal Lab:
                    @if ($item->jadwal->status_jadwal === 'menunggu_jadwal')
                      <span class="text-amber-700">Menunggu Penjadwalan RTPU</span>
                    @else
                      <span class="text-slate-900">{{ $item->jadwal->waktu_mulai?->translatedFormat('d M Y, H:i') }} WIB</span>
                    @endif
                  </span>
                  @if ($item->jadwal->lokasi_atau_link)
                    <span class="text-slate-500">Lokasi: <strong class="text-slate-800">{{ $item->jadwal->lokasi_atau_link }}</strong></span>
                  @endif
                </div>
              @endif
            </div>
          @endforeach
        </div>
      </section>

      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-3 text-xs">
        <h2 class="text-sm font-bold text-slate-900">Rincian Biaya</h2>
        <div class="flex justify-between text-slate-600">
          <span>Subtotal</span>
          <span class="font-semibold text-slate-900">{{ $fmt($transaksi->subtotal) }}</span>
        </div>
        <div class="flex justify-between text-slate-600">
          <span>Biaya Administrasi BLU</span>
          <span class="font-semibold text-slate-900">{{ $fmt($transaksi->biaya_admin) }}</span>
        </div>
        <div class="pt-3 border-t border-slate-100 flex justify-between items-center">
          <span class="font-bold text-slate-800">Total Pembayaran</span>
          <span class="text-xl font-extrabold text-[#04786B]">{{ $fmt($transaksi->total_harga) }}</span>
        </div>
      </section>

      @if ($transaksi->catatan_pembeli)
        <section class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs text-xs space-y-1">
          <div class="font-bold text-slate-700">Catatan Pembeli</div>
          <p class="text-slate-600 leading-relaxed">{{ $transaksi->catatan_pembeli }}</p>
        </section>
      @endif

    </div>

    <!-- KANAN: Info Pembeli, Pembayaran & Upload Bukti -->
    <div class="lg:col-span-5 space-y-5">

      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-3 text-xs">
        <div class="flex items-center gap-2">
          <i data-lucide="user" class="w-4 h-4 text-[#04786B]"></i>
          <h2 class="text-sm font-bold text-slate-900">Informasi Pemesan</h2>
        </div>
        <div class="space-y-2 text-[11px]">
          <div class="flex justify-between gap-3"><span class="text-slate-500">Nama</span><span class="font-bold text-slate-900 text-right">{{ $pembeli?->nama_lengkap ?: $pembeli?->name }}</span></div>
          <div class="flex justify-between gap-3"><span class="text-slate-500">Email</span><span class="font-semibold text-slate-800 text-right">{{ $pembeli?->email }}</span></div>
          @if ($pembeli?->nama_perusahaan)
            <div class="flex justify-between gap-3"><span class="text-slate-500">Instansi</span><span class="font-bold text-slate-900 text-right">{{ $pembeli->nama_perusahaan }}</span></div>
          @endif
          @if ($pembeli?->nomor_telepon)
            <div class="flex justify-between gap-3"><span class="text-slate-500">Telepon</span><span class="font-semibold text-slate-800">{{ $pembeli->nomor_telepon }}</span></div>
          @endif
          @if ($pembeli?->alamat)
            <div class="flex justify-between gap-3"><span class="text-slate-500">Alamat</span><span class="font-semibold text-slate-800 text-right max-w-[220px]">{{ $pembeli->alamat }}</span></div>
          @endif
        </div>
      </section>

      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <i data-lucide="landmark" class="w-4 h-4 text-[#04786B]"></i>
            <h2 class="text-sm font-bold text-slate-900">Pembayaran BLU PNJ</h2>
          </div>
          <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B]">{{ $rekBank }}</span>
        </div>

        <div class="rounded-xl bg-[#FAF6F2] border border-[#EFE0D3] p-4 space-y-2 text-xs">
          <div class="flex justify-between">
            <span class="text-slate-500">Atas Nama</span>
            <span class="font-bold text-slate-800 text-right">{{ $rekNama }}</span>
          </div>
          <div class="flex items-center justify-between pt-2 border-t border-[#EFE0D3]">
            <span id="detailNorek" class="text-base font-extrabold font-mono tracking-wider text-slate-900">{{ $rekNo }}</span>
            <button type="button" onclick="navigator.clipboard.writeText('{{ $rekNo }}'); this.textContent='Tersalin'"
                    class="px-2.5 py-1 rounded-lg bg-[#04786B] hover:bg-[#036257] text-white text-[10px] font-bold transition print:hidden">
              Salin
            </button>
          </div>
        </div>

        @if ($hasBukti)
          <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-2 text-xs">
            <div class="flex items-center justify-between">
              <span class="font-bold text-emerald-800 inline-flex items-center gap-1.5">
                <i data-lucide="file-check-2" class="w-4 h-4"></i> Bukti Transfer Terunggah
              </span>
              <a href="{{ asset('storage/' . $transaksi->url_bukti_pembayaran) }}" target="_blank"
                 class="font-bold text-[#04786B] hover:underline">Buka File &rarr;</a>
            </div>
            @if ($transaksi->status_pembayaran === 'lunas' && $transaksi->dikonfirmasiOleh)
              <p class="text-[11px] text-emerald-700">
                Dikonfirmasi oleh {{ $transaksi->dikonfirmasiOleh->name }}
                pada {{ $transaksi->dikonfirmasi_pada?->translatedFormat('d M Y, H:i') }}.
              </p>
            @endif
          </div>
        @endif

        @if ($transaksi->status_pembayaran === 'menunggu_pembayaran')
          <form action="{{ route('pesanan.bukti', $transaksi->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3 print:hidden">
            @csrf
            <label class="cursor-pointer rounded-xl border border-dashed border-[#DFC7B6] bg-[#FDF8F3] hover:bg-[#FAF0E6] p-4 flex flex-col items-center justify-center text-center transition">
              <i data-lucide="upload-cloud" class="w-5 h-5 text-[#04786B] mb-1.5"></i>
              <span class="text-xs font-semibold text-slate-800">{{ $hasBukti ? 'Ganti file bukti transfer' : 'Unggah file bukti transfer' }}</span>
              <span id="detailFileLabel" class="text-[10px] text-slate-400 mt-0.5">JPG, JPEG, PNG, atau PDF (Maks. 5MB)</span>
              <input type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf" required class="hidden"
                     onchange="document.getElementById('detailFileLabel').textContent = this.files[0]?.name || 'Pilih file'" />
            </label>
            <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-bold transition">
              {{ $hasBukti ? 'Perbarui Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}
            </button>
          </form>
        @endif
      </section>

    </div>
  </div>
</div>
@endsection
