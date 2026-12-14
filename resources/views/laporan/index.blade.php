@php
  $isRtpuLayout = auth()->check() && auth()->user()->isRtpu();
  $isP3mLayout  = auth()->check() && auth()->user()->isP3m();
  $isPimpLayout = auth()->check() && auth()->user()->isPimpinan();
  $lapLayout    = $isRtpuLayout ? 'layouts.rtpu' : ($isP3mLayout ? 'layouts.p3m' : ($isPimpLayout ? 'layouts.pimpinan' : 'layouts.app'));
@endphp
@extends($lapLayout, ['activeMenu' => 'laporan', 'breadcrumb' => 'Laporan Keuangan & Analitik BLU'])

@section('title', 'Laporan Keuangan & Analitik — PNJ PRIME')

@section('content')
<div class="{{ ($isRtpuLayout || $isP3mLayout || $isPimpLayout) ? '' : 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8' }}">

{{-- ─── Header & Aksi Ekspor ───────────────────────────────────────────────── --}}
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-[#04786B] hover:underline inline-flex items-center mb-1">
            &larr; Kembali ke Dashboard
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Laporan Keuangan &amp; Analitik BLU</h1>
        <p class="text-gray-500 text-sm mt-0.5">
            Rekapitulasi penerimaan rekening BLU, margin inovasi, tren bulanan, dan status operasional layanan.
        </p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('laporan.export', request()->query()) }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-xl shadow-sm transition">
            <span>📥</span> Ekspor CSV (Excel)
        </a>
        <button type="button" onclick="window.print()"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-semibold rounded-xl shadow-sm transition">
            <span>🖨️</span> Cetak
        </button>
    </div>
</div>

{{-- ─── Filter Periode & Status ────────────────────────────────────────────── --}}
<div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-5 shadow-sm mb-6">
    <form action="{{ route('laporan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
        <div>
            <label for="start_date" class="block text-xs font-semibold text-gray-600 mb-1">Dari Tanggal</label>
            <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#04786B]">
        </div>
        <div>
            <label for="end_date" class="block text-xs font-semibold text-gray-600 mb-1">Sampai Tanggal</label>
            <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-[#04786B]">
        </div>
        <div>
            <label for="status" class="block text-xs font-semibold text-gray-600 mb-1">Status Pembayaran</label>
            <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-xl text-xs bg-white focus:outline-none focus:ring-2 focus:ring-[#04786B]">
                <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
                <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="menunggu_pembayaran" {{ $status === 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                <option value="gagal" {{ $status === 'gagal' ? 'selected' : '' }}>Gagal</option>
                <option value="dibatalkan" {{ $status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="flex-1 px-4 py-2 bg-[#04786B] hover:bg-[#036257] text-white text-xs font-semibold rounded-xl transition">
                Terapkan Filter
            </button>
            @if(request()->hasAny(['start_date', 'end_date', 'status']))
                <a href="{{ route('laporan.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- ─── KPI Cards Keuangan ─────────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs font-medium text-gray-500">Total Pendapatan BLU (Lunas)</p>
        <p class="text-2xl font-extrabold text-emerald-700 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        <p class="text-[11px] text-gray-400 mt-1">{{ $jumlahLunas }} transaksi terkonfirmasi lunas</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs font-medium text-gray-500">Estimasi Margin Kotor (Jual - HPP)</p>
        <p class="text-2xl font-extrabold text-[#04786B] mt-1">Rp {{ number_format($estimasiMargin, 0, ',', '.') }}</p>
        <p class="text-[11px] text-gray-400 mt-1">Biaya admin BLU: Rp {{ number_format($totalBiayaAdmin, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs font-medium text-gray-500">Omzet Produk vs Jasa (Lunas)</p>
        <div class="mt-1 space-y-0.5 text-xs">
            <div class="flex justify-between">
                <span class="text-gray-600">Produk Fisik:</span>
                <span class="font-bold text-[#04786B]">Rp {{ number_format($pendapatanProduk, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Layanan Jasa:</span>
                <span class="font-bold text-teal-700">Rp {{ number_format($pendapatanJasa, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs font-medium text-gray-500">Menunggu Pembayaran</p>
        <p class="text-2xl font-extrabold text-amber-600 mt-1">Rp {{ number_format($nilaiPending, 0, ',', '.') }}</p>
        <p class="text-[11px] text-gray-400 mt-1">{{ $jumlahPending }} order belum lunas</p>
    </div>
</div>

{{-- ─── Grafik Tren Bulanan & Rekening BLU ─────────────────────────────────── --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    {{-- Tren Pendapatan 6 Bulan Terakhir --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="font-bold text-gray-900 text-base">Tren Pendapatan BLU (6 Bulan Terakhir)</h2>
                <p class="text-xs text-gray-500">Total nilai transaksi lunas per bulan</p>
            </div>
        </div>

        <div class="grid grid-cols-6 gap-3 items-end h-48 pt-6 border-b border-gray-100 pb-2">
            @foreach($trenBulanan as $bulan)
                @php
                    $pct = $bulan['total'] > 0 ? max(8, round(($bulan['total'] / $maxTren) * 100)) : 4;
                @endphp
                <div class="flex flex-col items-center h-full justify-end group">
                    <div class="text-[10px] font-semibold text-gray-600 mb-1 text-center">
                        {{ $bulan['total'] > 0 ? 'Rp ' . number_format($bulan['total'] / 1000, 0, ',', '.') . 'rb' : '0' }}
                    </div>
                    <div class="w-full max-w-[44px] rounded-t-lg transition-all {{ $bulan['total'] > 0 ? 'bg-[#04786B] group-hover:bg-[#036257]' : 'bg-gray-100' }}"
                         style="height: {{ $pct }}%"
                         title="{{ $bulan['label'] }}: Rp {{ number_format($bulan['total'], 0, ',', '.') }} ({{ $bulan['jumlah'] }} trx)">
                    </div>
                </div>
            @endforeach
        </div>
        <div class="grid grid-cols-6 gap-3 pt-2 text-center">
            @foreach($trenBulanan as $bulan)
                <div>
                    <div class="text-xs font-semibold text-gray-700">{{ $bulan['label'] }}</div>
                    <div class="text-[10px] text-gray-400">{{ $bulan['jumlah'] }} trx</div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Penerimaan per Rekening BLU --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h2 class="font-bold text-gray-900 text-base mb-1">Penerimaan per Rekening BLU</h2>
        <p class="text-xs text-gray-500 mb-4">Distribusi dana masuk per rekening resmi</p>

        <div class="space-y-3">
            @forelse($rekeningStats as $rek)
                <div class="p-3.5 rounded-xl bg-gray-50 border border-gray-200">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-gray-900">{{ $rek->nama_bank }}</span>
                        <span class="text-[11px] font-mono text-gray-500">{{ $rek->nomor_rekening }}</span>
                    </div>
                    <div class="text-[11px] text-gray-500 mt-0.5">{{ $rek->nama_rekening }}</div>
                    <div class="flex items-center justify-between mt-2 pt-2 border-t border-gray-200/70">
                        <span class="text-xs text-gray-500">{{ $rek->jumlah_lunas ?? 0 }} trx lunas</span>
                        <span class="text-sm font-extrabold text-emerald-700">
                            Rp {{ number_format((float) ($rek->total_masuk ?? 0), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-xs text-gray-400 text-center py-6">Belum ada data rekening BLU.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- ─── Analitik Operasional & Top Inovasi ─────────────────────────────────── --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Top 5 Inovasi / Jasa Terlaris --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <h2 class="font-bold text-gray-900 text-base mb-1">Top 5 Produk &amp; Jasa Berdasarkan Omzet</h2>
        <p class="text-xs text-gray-500 mb-4">Dihitung dari rincian item transaksi berstatus lunas</p>

        @if($topInovasi->isEmpty())
            <p class="text-xs text-gray-400 text-center py-8">Belum ada item terjual pada periode ini.</p>
        @else
            <div class="space-y-3">
                @foreach($topInovasi as $idx => $top)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-6 h-6 rounded-full bg-[#E6F4F1] text-[#04786B] text-xs font-bold flex items-center justify-center shrink-0">
                                {{ $idx + 1 }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-gray-900 truncate">{{ $top['judul'] }}</p>
                                <p class="text-[11px] text-gray-500">
                                    {{ $top['tipe_item'] === 'produk_fisik' ? 'Produk Fisik' : 'Layanan Jasa' }} &bull; {{ $top['terjual'] }} unit/sesi
                                </p>
                            </div>
                        </div>
                        <span class="text-xs font-extrabold text-emerald-700 shrink-0 ml-3">
                            Rp {{ number_format($top['omzet'], 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Ringkasan Analitik Katalog & Jadwal --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm space-y-5">
        <div>
            <h2 class="font-bold text-gray-900 text-base mb-1">Analitik Katalog Inovasi</h2>
            <p class="text-xs text-gray-500 mb-3">Distribusi status seluruh inovasi di sistem</p>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                <div class="p-3 rounded-xl bg-gray-50 border border-gray-100">
                    <div class="text-lg font-extrabold text-gray-900">{{ $analitikInovasi['total'] }}</div>
                    <div class="text-[11px] text-gray-500">Total</div>
                </div>
                <div class="p-3 rounded-xl bg-yellow-50 border border-yellow-100">
                    <div class="text-lg font-extrabold text-yellow-700">{{ $analitikInovasi['menunggu_validasi'] + $analitikInovasi['revisi'] }}</div>
                    <div class="text-[11px] text-yellow-700">Proses Kurasi</div>
                </div>
                <div class="p-3 rounded-xl bg-green-50 border border-green-100">
                    <div class="text-lg font-extrabold text-green-700">{{ $analitikInovasi['lolos_p3m'] }}</div>
                    <div class="text-[11px] text-green-700">Lolos P3M</div>
                </div>
                <div class="p-3 rounded-xl bg-[#E6F4F1] border border-[#B7DFD8]">
                    <div class="text-lg font-extrabold text-[#04786B]">{{ $analitikInovasi['published'] }}</div>
                    <div class="text-[11px] text-[#04786B]">Tayang Publik</div>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100">
            <h2 class="font-bold text-gray-900 text-base mb-1">Analitik Pelaksanaan Jasa Lab</h2>
            <p class="text-xs text-gray-500 mb-3">Status antrian penjadwalan jasa</p>
            <div class="grid grid-cols-3 gap-3 text-center">
                <div class="p-3 rounded-xl bg-orange-50 border border-orange-100">
                    <div class="text-lg font-extrabold text-orange-700">{{ $analitikJadwal['menunggu_jadwal'] }}</div>
                    <div class="text-[11px] text-orange-700">Menunggu Jadwal</div>
                </div>
                <div class="p-3 rounded-xl bg-[#E6F4F1] border border-[#B7DFD8]">
                    <div class="text-lg font-extrabold text-[#04786B]">{{ $analitikJadwal['terjadwal'] }}</div>
                    <div class="text-[11px] text-[#04786B]">Terjadwal</div>
                </div>
                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-100">
                    <div class="text-lg font-extrabold text-emerald-700">{{ $analitikJadwal['selesai'] }}</div>
                    <div class="text-[11px] text-emerald-700">Selesai</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ─── Tabel Rincian Transaksi Keuangan ───────────────────────────────────── --}}
<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
            <h2 class="font-semibold text-gray-800">Rincian Transaksi Keuangan</h2>
            <p class="text-xs text-gray-500 mt-0.5">Daftar order yang tercatat dalam sistem PNJ PRIME</p>
        </div>
        <span class="text-xs text-gray-400">Total: {{ $transaksiList->total() }} transaksi</span>
    </div>

    @if($transaksiList->isEmpty())
        <p class="text-center text-gray-400 text-sm py-10">Tidak ada transaksi pada filter yang dipilih.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3 text-left">No. Order</th>
                        <th class="px-6 py-3 text-left">Pembeli</th>
                        <th class="px-6 py-3 text-left">Rekening BLU</th>
                        <th class="px-6 py-3 text-right">Subtotal</th>
                        <th class="px-6 py-3 text-right">Admin</th>
                        <th class="px-6 py-3 text-right">Total</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($transaksiList as $trx)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-3 font-mono text-xs font-semibold text-gray-900">{{ $trx->nomor_order }}</td>
                            <td class="px-6 py-3">
                                <div class="text-xs font-medium text-gray-900">{{ $trx->pembeli?->name ?? '—' }}</div>
                                <div class="text-[11px] text-gray-400">{{ $trx->pembeli?->email ?? '' }}</div>
                            </td>
                            <td class="px-6 py-3 text-xs text-gray-600">
                                {{ $trx->rekeningBlu ? ($trx->rekeningBlu->nama_bank . ' (' . $trx->rekeningBlu->nomor_rekening . ')') : '—' }}
                            </td>
                            <td class="px-6 py-3 text-right text-xs text-gray-700">Rp {{ number_format((float) $trx->subtotal, 0, ',', '.') }}</td>
                            <td class="px-6 py-3 text-right text-xs text-gray-500">Rp {{ number_format((float) $trx->biaya_admin, 0, ',', '.') }}</td>
                            <td class="px-6 py-3 text-right text-xs font-bold text-gray-900">{{ $trx->total_format }}</td>
                            <td class="px-6 py-3">
                                @php
                                    $badge = match($trx->status_pembayaran) {
                                        'lunas'               => 'bg-green-100 text-green-700',
                                        'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-700',
                                        'gagal'               => 'bg-red-100 text-red-700',
                                        'dibatalkan'          => 'bg-gray-100 text-gray-700',
                                        default               => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $badge }}">
                                    {{ ucfirst(str_replace('_', ' ', $trx->status_pembayaran)) }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-xs text-gray-500">{{ $trx->created_at?->format('d M Y, H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($transaksiList->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $transaksiList->links() }}
            </div>
        @endif
    @endif
</div>
</div>

@endsection
