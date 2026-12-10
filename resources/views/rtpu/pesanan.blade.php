<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manajemen Pesanan &amp; Konfirmasi BLU - Admin RTPU PNJ Prime</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBF0E6; color: #1E293B; }</style>
</head>
<body class="min-h-screen flex bg-[#FBF0E6] text-slate-800 antialiased">

  @include('rtpu.partials.sidebar', ['active' => 'pesanan'])

  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-[#FBF0E6]/95 backdrop-blur border-b border-[#EAD9CA] px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
      <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
        <span>Sentra Bisnis &amp; Inovasi</span>
        <span>&gt;</span>
        <span class="text-[#04786B] font-bold">Manajemen Pesanan</span>
      </nav>
      <a href="{{ route('laporan.index') }}" class="px-3.5 py-1.5 rounded-xl bg-white border border-[#EAD9CA] text-xs font-bold text-[#04786B] hover:bg-[#FAF4EE] transition">
        Lihat Laporan BLU &rarr;
      </a>
    </header>

    <main class="p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
      @if (session('success'))
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
          <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
          <span class="px-2.5 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold uppercase">● Verifikasi Pembayaran BLU PNJ</span>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">Manajemen Pesanan &amp; Konfirmasi Pembayaran</h1>
          <p class="text-xs text-slate-600 mt-1">Verifikasi bukti transfer Bank Mandiri BLU PNJ, konfirmasi pelunasan pesanan, dan jadwalkan layanan lab.</p>
        </div>
      </div>

      <!-- KPI Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs">
          <div class="text-[10px] font-extrabold uppercase text-slate-400">Total Pesanan</div>
          <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-sky-200 shadow-2xs">
          <div class="text-[10px] font-extrabold uppercase text-sky-700">Menunggu Verifikasi RTPU</div>
          <div class="text-2xl font-extrabold text-sky-700 mt-1">{{ $stats['menunggu_verifikasi'] }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-amber-200 shadow-2xs">
          <div class="text-[10px] font-extrabold uppercase text-amber-700">Belum Unggah Bukti</div>
          <div class="text-2xl font-extrabold text-amber-700 mt-1">{{ $stats['menunggu_pembayaran'] }}</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-emerald-200 shadow-2xs">
          <div class="text-[10px] font-extrabold uppercase text-emerald-700">Terverifikasi Lunas</div>
          <div class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $stats['lunas'] }}</div>
        </div>
      </div>

      <!-- Filter & Search -->
      <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] shadow-2xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5 text-xs font-bold">
          @foreach ([
            'semua'               => 'Semua (' . $stats['total'] . ')',
            'menunggu_verifikasi' => 'Perlu Verifikasi (' . $stats['menunggu_verifikasi'] . ')',
            'menunggu_pembayaran' => 'Menunggu Bukti (' . $stats['menunggu_pembayaran'] . ')',
            'lunas'               => 'Lunas (' . $stats['lunas'] . ')',
          ] as $key => $label)
            <a href="{{ route('rtpu.pesanan.index', array_filter(['status' => $key, 'q' => $search])) }}"
               class="px-3.5 py-2 rounded-xl transition {{ $status === $key ? 'bg-[#04786B] text-white' : 'bg-[#FAF4EE] text-slate-600 hover:text-[#04786B]' }}">
              {{ $label }}
            </a>
          @endforeach
        </div>

        <form action="{{ route('rtpu.pesanan.index') }}" method="GET" class="flex items-center gap-2">
          <input type="hidden" name="status" value="{{ $status }}">
          <input type="text" name="q" value="{{ $search }}" placeholder="Cari no. order / pemesan..."
                 class="px-3.5 py-2 text-xs rounded-xl bg-[#FAF4EE] border border-[#E7D4C5] focus:outline-none focus:border-[#04786B] w-56">
          <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#04786B] text-white text-xs font-bold hover:bg-[#036257] transition">Cari</button>
        </form>
      </div>

      <!-- Tabel Pesanan -->
      <section class="bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
        @if ($transaksiList->isEmpty())
          <div class="p-10 text-center text-xs text-slate-500">Belum ada data pesanan yang sesuai filter.</div>
        @else
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-[#FCF9F6]">
                  <th class="py-3.5 px-5">No. Order &amp; Item</th>
                  <th class="py-3.5 px-4">Pemesan</th>
                  <th class="py-3.5 px-4">Total</th>
                  <th class="py-3.5 px-4">Bukti Transfer</th>
                  <th class="py-3.5 px-4">Status</th>
                  <th class="py-3.5 px-5 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                @foreach ($transaksiList as $trx)
                  @php
                    $firstItem = $trx->items->first();
                    $extra     = max(0, $trx->items->count() - 1);
                    $hasBukti  = ! empty($trx->url_bukti_pembayaran);
                    $badge = match (true) {
                      $trx->status_pembayaran === 'lunas'                           => ['bg-emerald-50 text-emerald-700', 'bg-emerald-500', 'Lunas'],
                      $trx->status_pembayaran === 'menunggu_pembayaran' && $hasBukti => ['bg-sky-50 text-sky-700', 'bg-sky-500', 'Menunggu Verifikasi RTPU'],
                      $trx->status_pembayaran === 'menunggu_pembayaran'             => ['bg-amber-50 text-amber-700', 'bg-amber-500', 'Menunggu Pembayaran'],
                      default                                                       => ['bg-slate-100 text-slate-600', 'bg-slate-400', ucfirst(str_replace('_', ' ', $trx->status_pembayaran))],
                    };
                  @endphp
                  <tr class="hover:bg-[#FCF9F6] transition">
                    <td class="py-4 px-5">
                      <a href="{{ route('rtpu.pesanan.show', $trx->id) }}" class="font-mono font-bold text-[#04786B] hover:underline">#{{ $trx->nomor_order }}</a>
                      <div class="font-bold text-slate-900 mt-0.5">
                        {{ $firstItem?->judul_saat_transaksi ?? 'Pesanan PNJ Prime' }}
                        @if ($extra > 0) <span class="font-normal text-slate-500">(+{{ $extra }} item)</span> @endif
                      </div>
                      <div class="text-[10px] text-slate-400 mt-0.5">{{ $trx->created_at?->translatedFormat('d M Y, H:i') }}</div>
                    </td>
                    <td class="py-4 px-4">
                      <div class="font-bold text-slate-800">{{ $trx->pembeli?->name ?? '-' }}</div>
                      <div class="text-[10px] text-slate-500">{{ $trx->pembeli?->nama_perusahaan ?: $trx->pembeli?->email }}</div>
                    </td>
                    <td class="py-4 px-4 font-extrabold text-slate-900 whitespace-nowrap">
                      Rp {{ number_format((float) $trx->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="py-4 px-4 whitespace-nowrap">
                      @if ($hasBukti)
                        <a href="{{ asset('storage/' . $trx->url_bukti_pembayaran) }}" target="_blank"
                           class="inline-flex items-center gap-1 text-[#04786B] font-bold hover:underline">
                          <i data-lucide="file-check-2" class="w-3.5 h-3.5"></i> Lihat Bukti
                        </a>
                      @else
                        <span class="text-slate-400">Belum diunggah</span>
                      @endif
                    </td>
                    <td class="py-4 px-4 whitespace-nowrap">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $badge[0] }} text-[11px] font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full {{ $badge[1] }}"></span>
                        {{ $badge[2] }}
                      </span>
                    </td>
                    <td class="py-4 px-5 text-right whitespace-nowrap">
                      <div class="inline-flex items-center gap-1.5">
                        <a href="{{ route('rtpu.pesanan.show', $trx->id) }}"
                           class="px-2.5 py-1.5 rounded-lg bg-[#FAF4EE] hover:bg-[#F2E4D7] border border-[#E7D4C5] text-slate-700 font-semibold">
                          Detail
                        </a>
                        @if ($trx->status_pembayaran === 'menunggu_pembayaran')
                          <form action="{{ route('rtpu.transaksi.konfirmasi', $trx->id) }}" method="POST"
                                onsubmit="return confirm('Konfirmasi pembayaran order #{{ $trx->nomor_order }} sebagai LUNAS?')">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-[#04786B] hover:bg-[#036257] text-white font-semibold transition">
                              Konfirmasi Lunas
                            </button>
                          </form>
                        @endif
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @if ($transaksiList->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $transaksiList->links() }}</div>
          @endif
        @endif
      </section>
    </main>
  </div>

  <script>lucide.createIcons();</script>
</body>
</html>
