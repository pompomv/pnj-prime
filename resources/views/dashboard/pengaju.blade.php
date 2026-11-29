@extends('layouts.app')

@section('title', 'Dashboard — PNJ PRIME')

@section('content')

{{-- ─── Header ─────────────────────────────────────────────────────────────── --}}
<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            Selamat datang, <span class="text-blue-800">{{ $user->name }}</span> 👋
        </h1>
        <p class="text-gray-500 text-sm mt-1">
            Jelajahi etalase untuk membeli/menyewa produk &amp; layanan lab, serta pantau inovasi milik Anda.
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('katalog.produk') }}" class="inline-flex items-center px-4 py-2.5 bg-blue-800 hover:bg-blue-900 text-white font-semibold text-sm rounded-xl shadow-sm transition">
            <span class="mr-2">🛍️</span> Katalog Produk &rarr;
        </a>
        <a href="{{ route('katalog.lab') }}" class="inline-flex items-center px-4 py-2.5 bg-teal-700 hover:bg-teal-800 text-white font-semibold text-sm rounded-xl shadow-sm transition">
            <span class="mr-2">🔬</span> Layanan Lab &rarr;
        </a>
    </div>
</div>

{{-- ─── Info Alur Pengajuan ────────────────────────────────────────────────── --}}
<div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-xl text-xs text-blue-900 flex items-center gap-3">
    <span class="text-base">ℹ️</span>
    <span>Anda dapat membeli/menyewa barang dan layanan lab di etalase layaknya pengguna eksternal. Untuk pendaftaran inovasi baru, pengajuan dilakukan melalui <strong>Admin Jurusan / P3M</strong>.</span>
</div>

{{-- ─── Stat Cards ──────────────────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs text-gray-500 mb-1">Total Pesanan / Sewa</p>
        <p class="text-3xl font-bold text-gray-900">{{ $stats['total_pesanan'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs text-gray-500 mb-1">Pesanan Aktif</p>
        <p class="text-3xl font-bold text-indigo-600">{{ $stats['pesanan_aktif'] ?? 0 }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs text-gray-500 mb-1">Inovasi Milik Saya</p>
        <p class="text-3xl font-bold text-gray-900">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs text-gray-500 mb-1">Lolos Kurasi P3M</p>
        <p class="text-3xl font-bold text-green-600">{{ $stats['lolos'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
        <p class="text-xs text-gray-500 mb-1">Tayang di Etalase</p>
        <p class="text-3xl font-bold text-blue-600">{{ $stats['published'] }}</p>
    </div>
</div>

{{-- ─── Riwayat Pembelian & Sewa Jasa ──────────────────────────────────────── --}}
<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-semibold text-gray-800">Riwayat Pembelian &amp; Sewa Layanan</h2>
        <span class="text-xs text-gray-500">Rekening Resmi BLU PNJ</span>
    </div>

    @if($transaksiList->isEmpty())
        <div class="py-10 text-center text-gray-400">
            <p class="text-sm">Belum ada transaksi pembelian produk atau sewa/booking jasa.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3 text-left">Nomor Order</th>
                        <th class="px-6 py-3 text-left">Total Pembayaran</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($transaksiList as $transaksi)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-mono font-medium text-gray-900">{{ $transaksi->nomor_order }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-800">{{ $transaksi->total_format }}</td>
                        <td class="px-6 py-4">
                            @php
                                $trxColor = match($transaksi->status_pembayaran) {
                                    'lunas'               => 'bg-green-100 text-green-700',
                                    'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-700',
                                    'gagal'               => 'bg-red-100 text-red-700',
                                    'dibatalkan'          => 'bg-gray-100 text-gray-700',
                                    default               => 'bg-gray-100 text-gray-700',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $trxColor }}">
                                {{ ucfirst(str_replace('_', ' ', $transaksi->status_pembayaran)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-xs">{{ $transaksi->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- ─── Table ───────────────────────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <h2 class="font-semibold text-gray-800">Inovasi Saya</h2>
    </div>

    @if($inovasiList->isEmpty())
        <div class="py-12 text-center text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p>Belum ada inovasi yang diajukan.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3 text-left">Judul</th>
                        <th class="px-6 py-3 text-left">Tipe</th>
                        <th class="px-6 py-3 text-left">Status Kurasi</th>
                        <th class="px-6 py-3 text-left">Harga Jual</th>
                        <th class="px-6 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($inovasiList as $inovasi)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $inovasi->judul }}</td>
                        <td class="px-6 py-4">
                            @if($inovasi->tipe_item === 'produk_fisik')
                                <span class="px-2 py-0.5 rounded-full text-xs bg-indigo-100 text-indigo-700">Produk Fisik</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-xs bg-teal-100 text-teal-700">Jasa</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusColor = match($inovasi->status_kurasi) {
                                    'menunggu_validasi' => 'bg-yellow-100 text-yellow-700',
                                    'revisi'            => 'bg-orange-100 text-orange-700',
                                    'ditolak'           => 'bg-red-100 text-red-700',
                                    'lolos_p3m'         => 'bg-green-100 text-green-700',
                                    default             => 'bg-gray-100 text-gray-700',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $statusColor }}">
                                {{ $inovasi->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-700">
                            {{ $inovasi->harga_jual ? $inovasi->harga_format : '—' }}
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('inovasi.show', $inovasi->id) }}" class="text-blue-600 hover:underline text-xs font-semibold">Detail &rarr;</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
