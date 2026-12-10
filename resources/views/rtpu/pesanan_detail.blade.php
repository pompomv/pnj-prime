<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Detail Pesanan #{{ $transaksi->nomor_order }} - Admin RTPU PNJ Prime</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBF0E6; color: #1E293B; }</style>
</head>
<body class="min-h-screen flex bg-[#FBF0E6] text-slate-800 antialiased">

  @include('rtpu.partials.sidebar', ['active' => 'pesanan'])

  @php
    $fmt = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $hasBukti = ! empty($transaksi->url_bukti_pembayaran);
    $badge = match (true) {
      $transaksi->status_pembayaran === 'lunas'                           => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500', 'Lunas'],
      $transaksi->status_pembayaran === 'menunggu_pembayaran' && $hasBukti => ['bg-sky-50 text-sky-700 border-sky-200', 'bg-sky-500', 'Menunggu Verifikasi RTPU'],
      $transaksi->status_pembayaran === 'menunggu_pembayaran'             => ['bg-amber-50 text-amber-700 border-amber-200', 'bg-amber-500', 'Menunggu Pembayaran'],
      default                                                             => ['bg-slate-100 text-slate-600 border-slate-200', 'bg-slate-400', ucfirst(str_replace('_', ' ', $transaksi->status_pembayaran))],
    };
  @endphp

  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-[#FBF0E6]/95 backdrop-blur border-b border-[#EAD9CA] px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
      <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
        <a href="{{ route('rtpu.pesanan.index') }}" class="hover:text-[#04786B]">Manajemen Pesanan</a>
        <span>&gt;</span>
        <span class="text-[#04786B] font-bold">#{{ $transaksi->nomor_order }}</span>
      </nav>
      <a href="{{ route('rtpu.pesanan.index') }}" class="px-3.5 py-1.5 rounded-xl bg-white border border-[#EAD9CA] text-xs font-bold text-slate-700 hover:text-[#04786B]">
        &larr; Kembali ke Daftar Pesanan
      </a>
    </header>

    <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">
      @if (session('success'))
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
          <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
          <div class="flex items-center gap-3">
            <h1 class="text-2xl font-extrabold text-slate-900">Detail Pesanan #{{ $transaksi->nomor_order }}</h1>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-bold {{ $badge[0] }}">
              <span class="w-2 h-2 rounded-full {{ $badge[1] }}"></span>
              {{ $badge[2] }}
            </span>
          </div>
          <p class="text-xs text-slate-500 mt-1">Dibuat pada {{ $transaksi->created_at?->translatedFormat('d M Y, H:i') }} WIB</p>
        </div>

        @if ($transaksi->status_pembayaran === 'menunggu_pembayaran')
          <form action="{{ route('rtpu.transaksi.konfirmasi', $transaksi->id) }}" method="POST"
                onsubmit="return confirm('Konfirmasi pembayaran order #{{ $transaksi->nomor_order }} sebagai LUNAS?')">
            @csrf
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold shadow-sm transition inline-flex items-center gap-2">
              <i data-lucide="check-circle-2" class="w-4 h-4"></i>
              <span>Konfirmasi Pembayaran Lunas</span>
            </button>
          </form>
        @endif
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 space-y-5">
          <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
            <h2 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100">Item Pesanan ({{ $transaksi->items->count() }})</h2>
            <div class="space-y-3">
              @foreach ($transaksi->items as $item)
                <div class="p-4 rounded-xl bg-[#FCF9F6] border border-[#F2E5DA] space-y-2.5">
                  <div class="flex items-start justify-between gap-4">
                    <div>
                      <div class="text-[10px] font-bold uppercase {{ $item->tipe_item === 'jasa' ? 'text-[#8C5828]' : 'text-[#04786B]' }}">
                        {{ $item->tipe_item === 'jasa' ? 'Layanan Jasa Lab' : 'Produk Inovasi' }}
                      </div>
                      <div class="text-sm font-bold text-slate-900 mt-0.5">{{ $item->judul_saat_transaksi }}</div>
                      <div class="text-[11px] text-slate-500 mt-0.5">{{ $item->kuantitas }} &times; {{ $fmt($item->harga_saat_transaksi) }}</div>
                    </div>
                    <div class="text-sm font-extrabold text-slate-900 shrink-0">{{ $fmt($item->subtotal) }}</div>
                  </div>

                  @if ($item->tipe_item === 'jasa')
                    <div class="pt-2.5 border-t border-[#EFE0D3] flex flex-wrap items-center justify-between gap-2 text-xs">
                      <span class="text-slate-600">
                        Jadwal:
                        <strong>{{ $item->jadwal?->status_jadwal === 'menunggu_jadwal' ? 'Menunggu Jadwal' : ($item->jadwal?->waktu_mulai?->translatedFormat('d M Y, H:i') ?? '-') }}</strong>
                      </span>
                      <div class="flex items-center gap-2">
                        <a href="{{ route('rtpu.jadwal.form', $item->id) }}" class="px-3 py-1 rounded-lg bg-[#FAF4EE] border border-[#E7D4C5] text-[#04786B] font-bold text-[11px] hover:bg-[#F2E4D7]">
                          Atur Jadwal Lab
                        </a>
                        @if ($item->jadwal && $item->jadwal->status_jadwal === 'terjadwal')
                          <form action="{{ route('rtpu.jadwal.selesai', $item->jadwal->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-600 text-white font-bold text-[11px] hover:bg-emerald-700">Tandai Selesai</button>
                          </form>
                        @endif
                      </div>
                    </div>
                  @endif
                </div>
              @endforeach
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-1.5 text-xs">
              <div class="flex justify-between text-slate-600"><span>Subtotal</span><span class="font-semibold">{{ $fmt($transaksi->subtotal) }}</span></div>
              <div class="flex justify-between text-slate-600"><span>Biaya Admin BLU</span><span class="font-semibold">{{ $fmt($transaksi->biaya_admin) }}</span></div>
              <div class="flex justify-between items-center pt-2 border-t border-slate-100">
                <span class="font-bold text-slate-900">Total Pembayaran</span>
                <span class="text-lg font-extrabold text-[#04786B]">{{ $fmt($transaksi->total_harga) }}</span>
              </div>
            </div>
          </section>

          @if ($transaksi->catatan_pembeli)
            <section class="bg-white rounded-2xl p-5 border border-[#F0E2D6] text-xs space-y-1">
              <div class="font-bold text-slate-700">Catatan Pembeli</div>
              <p class="text-slate-600">{{ $transaksi->catatan_pembeli }}</p>
            </section>
          @endif
        </div>

        <div class="lg:col-span-5 space-y-5">
          <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-3 text-xs">
            <h2 class="text-sm font-bold text-slate-900">Data Pemesan</h2>
            <div class="space-y-2 text-[11px]">
              <div class="flex justify-between gap-2"><span class="text-slate-500">Nama</span><span class="font-bold text-slate-900">{{ $transaksi->pembeli?->name ?? '-' }}</span></div>
              <div class="flex justify-between gap-2"><span class="text-slate-500">Email</span><span class="font-semibold text-slate-800">{{ $transaksi->pembeli?->email ?? '-' }}</span></div>
              @if ($transaksi->pembeli?->nama_perusahaan)
                <div class="flex justify-between gap-2"><span class="text-slate-500">Perusahaan</span><span class="font-bold text-slate-900">{{ $transaksi->pembeli->nama_perusahaan }}</span></div>
              @endif
              @if ($transaksi->pembeli?->nomor_telepon)
                <div class="flex justify-between gap-2"><span class="text-slate-500">No. Telepon</span><span class="font-semibold text-slate-800">{{ $transaksi->pembeli->nomor_telepon }}</span></div>
              @endif
            </div>
          </section>

          <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-3 text-xs">
            <h2 class="text-sm font-bold text-slate-900">Rekening &amp; Bukti Pembayaran</h2>
            <div class="p-3.5 rounded-xl bg-[#FAF6F2] border border-[#EFE0D3] space-y-1 text-[11px]">
              <div class="font-bold text-slate-800">{{ $transaksi->rekeningBlu?->nama_bank ?? 'Bank Mandiri' }}</div>
              <div class="text-slate-600">{{ $transaksi->rekeningBlu?->nama_rekening ?? 'Rekening Penerimaan BPO PNJ BLU' }}</div>
              <div class="font-mono font-extrabold text-slate-900">{{ $transaksi->rekeningBlu?->nomor_rekening ?? '1234567890' }}</div>
            </div>

            @if ($hasBukti)
              <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-2">
                <div class="flex items-center justify-between">
                  <span class="font-bold text-emerald-800">Bukti Transfer Tersedia</span>
                  <a href="{{ asset('storage/' . $transaksi->url_bukti_pembayaran) }}" target="_blank" class="font-bold text-[#04786B] hover:underline">Buka File &rarr;</a>
                </div>
                @if ($transaksi->dikonfirmasiOleh)
                  <div class="text-[11px] text-emerald-700">
                    Dikonfirmasi oleh {{ $transaksi->dikonfirmasiOleh->name }} ({{ $transaksi->dikonfirmasi_pada?->translatedFormat('d M Y, H:i') }})
                  </div>
                @endif
              </div>
            @else
              <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px]">
                Pembeli belum mengunggah bukti transfer.
              </div>
            @endif
          </section>
        </div>
      </div>
    </main>
  </div>

  <script>lucide.createIcons();</script>
</body>
</html>
