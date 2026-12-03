<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Semua Transaksi - PNJ Prime</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FBF0E6;
            color: #1E293B;
        }
    </style>
</head>

<body class="min-h-screen flex bg-[#FBF0E6] text-slate-800 antialiased">

    <!-- LEFT SIDEBAR -->
    <aside class="w-64 bg-white border-r border-[#EAD9CA] flex flex-col justify-between shrink-0 sticky top-0 h-screen">
        <div class="p-5 space-y-6">
            <a href="{{ url('/beranda') }}" class="flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-xl bg-[#04786B] text-white font-extrabold text-sm flex items-center justify-center shadow-2xs">
                    P
                </div>
                <div>
                    <div class="text-sm font-extrabold text-slate-900 leading-none">PNJ Prime</div>
                    <div class="text-[10px] font-medium text-slate-400 mt-1">Dasbor Pimpinan</div>
                </div>
            </a>

            <nav class="space-y-1.5 text-xs font-semibold">
                <a href="{{ url('/preview-dashboard/p3m') }}"
                    class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-[#FAF4EE] hover:text-[#04786B] transition">
                    <i data-lucide="badge-check" class="w-4 h-4 text-slate-400"></i>
                    <span>Kurasi &amp; Harga Inovasi</span>
                </a>

                <a href="{{ url('/preview-dashboard/pimpinan') }}"
                    class="flex items-center gap-3 px-3.5 py-3 rounded-xl bg-[#04786B] text-white font-bold shadow-xs">
                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                    <span>Laporan Transaksi &amp; Analitik</span>
                </a>
            </nav>
        </div>

        <div class="p-4 space-y-3">
            <div class="p-3 rounded-2xl bg-[#FCF5EE] border border-[#EFE0D3] flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-full bg-[#E6EFEA] text-[#04786B] font-extrabold text-xs flex items-center justify-center shrink-0">
                    HK
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-extrabold text-slate-900 truncate">Prof. Hendra K.</div>
                    <div class="text-[10px] text-slate-500 truncate">Pimpinan / Kurator Utama</div>
                </div>
            </div>

            <a href="{{ url('/preview-dashboard/pimpinan') }}"
                class="flex items-center justify-center gap-1.5 py-2 rounded-xl text-[11px] font-semibold text-slate-500 hover:text-[#04786B] hover:bg-[#FAF4EE] transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Analitik</span>
            </a>
        </div>
    </aside>

    <!-- RIGHT MAIN CONTENT -->
    <div class="flex-1 flex flex-col min-w-0 justify-between">

        <!-- TOP BAR -->
        <header
            class="h-16 bg-white/95 backdrop-blur border-b border-[#EAD9CA] px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="text-sm font-extrabold text-slate-800">
                Sistem Tata Kelola Inovasi PNJ Prime
            </div>

            <div class="flex items-center gap-3">
                <div class="relative hidden sm:block w-64">
                    <input type="text" onkeyup="filterPimpinanTable(this.value)"
                        placeholder="Cari inovasi atau laporan..."
                        class="w-full pl-9 pr-3.5 py-1.5 rounded-xl bg-[#FAF4EE] border border-[#E7D4C5] text-xs focus:outline-none focus:border-[#04786B]" />
                    <i data-lucide="search"
                        class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
                <button type="button" class="p-2 rounded-xl hover:bg-[#FAF4EE] text-slate-600">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                </button>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">

            <!-- Breadcrumb & Heading -->
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="space-y-1.5">
                    <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                        <a href="{{ url('/preview-dashboard/pimpinan') }}"
                            class="inline-flex items-center gap-1 hover:text-[#04786B]">
                            <i data-lucide="home" class="w-3.5 h-3.5"></i> Beranda
                        </a>
                        <span>&gt;</span>
                        <span class="text-[#04786B] font-bold">Semua Transaksi</span>
                    </nav>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Semua Transaksi Komersial</h1>
                    <p class="text-xs text-slate-500 max-w-2xl">
                        Daftar lengkap 126 transaksi resmi pendapatan layanan inovasi riset, pengujian laboratorium, dan
                        sertifikasi vokasi Badan Layanan Umum Politeknik Negeri Jakarta.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="alert('Mengekspor Rekap Kas BLU ke Excel (.xlsx)...')"
                        class="px-3.5 py-2 rounded-xl bg-white border border-[#E7D4C5] hover:bg-[#FAF4EE] text-xs font-bold text-slate-700 transition">
                        Ekspor Excel
                    </button>
                    <button type="button" onclick="window.print()"
                        class="px-3.5 py-2 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-bold transition">
                        Cetak Rekap
                    </button>
                </div>
            </div>

            <!-- 4 KPI CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] shadow-2xs space-y-2">
                    <div class="flex items-center justify-between text-[10px] font-bold uppercase text-slate-400">
                        <span>Total Transaksi Masuk</span>
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 text-[#04786B]"></i>
                    </div>
                    <div class="text-xs font-semibold text-slate-600">126 Transaksi</div>
                    <div class="text-base font-extrabold text-[#04786B]">Rp 482.750.000</div>
                    <div class="h-1 w-full bg-[#04786B] rounded-full"></div>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] shadow-2xs space-y-2">
                    <div class="flex items-center justify-between text-[10px] font-bold uppercase text-slate-400">
                        <span>Lunas &amp; BAST Terbit</span>
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-[#04786B]"></i>
                    </div>
                    <div class="text-xs font-semibold text-slate-600">114 Transaksi</div>
                    <div class="text-base font-extrabold text-[#04786B]">Rp 441.200.000</div>
                    <div class="h-1 w-11/12 bg-[#04786B] rounded-full"></div>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] shadow-2xs space-y-2">
                    <div class="flex items-center justify-between text-[10px] font-bold uppercase text-slate-400">
                        <span>Menunggu Pembayaran</span>
                        <i data-lucide="hourglass" class="w-4 h-4 text-amber-600"></i>
                    </div>
                    <div class="text-xs font-semibold text-slate-600">8 Transaksi</div>
                    <div class="text-base font-extrabold text-slate-900">Rp 28.550.000</div>
                </div>

                <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] shadow-2xs space-y-2">
                    <div class="flex items-center justify-between text-[10px] font-bold uppercase text-slate-400">
                        <span>Proses Rekonsiliasi BLU</span>
                        <i data-lucide="refresh-cw" class="w-4 h-4 text-sky-600"></i>
                    </div>
                    <div class="text-xs font-semibold text-slate-600">4 Transaksi</div>
                    <div class="text-base font-extrabold text-slate-900">Rp 13.000.000</div>
                </div>
            </div>

            <!-- FILTER BOX -->
            <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs space-y-4">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative flex-1 min-w-[240px]">
                        <input id="trxSearchInput" type="text" onkeyup="filterPimpinanTable(this.value)"
                            placeholder="Cari nomor transaksi (#PNJ-...), pemesan, atau nama layanan..."
                            class="w-full pl-9 pr-4 py-2 rounded-xl bg-[#FAF6F2] border border-[#E7D4C5] text-xs focus:outline-none focus:border-[#04786B]" />
                        <i data-lucide="search"
                            class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    </div>

                    <select
                        class="px-3.5 py-2 rounded-xl bg-[#FAF6F2] border border-[#E7D4C5] text-xs font-semibold text-slate-700">
                        <option>Kuartal 4 (Okt - Des 2025)</option>
                        <option>Kuartal 3 (Jul - Sep 2025)</option>
                    </select>

                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 px-2">
                        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i> Filter Lanjutan
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Kategori
                            Layanan</label>
                        <select id="trxCatSelect" onchange="applyPimpinanFilters()"
                            class="w-full px-3 py-2 rounded-xl bg-white border border-[#E7D4C5] text-xs font-semibold">
                            <option value="">Semua Kategori</option>
                            <option value="Jasa Pengujian Lab">Jasa Pengujian Lab</option>
                            <option value="Sertifikasi Vokasi">Sertifikasi Vokasi</option>
                            <option value="Inovasi Riset Vokasi">Inovasi Riset Vokasi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Status
                            Transaksi</label>
                        <select id="trxStatusSelect" onchange="applyPimpinanFilters()"
                            class="w-full px-3 py-2 rounded-xl bg-white border border-[#E7D4C5] text-xs font-semibold">
                            <option value="">Semua Status</option>
                            <option value="Lunas & BAST Terbit">Lunas &amp; BAST Terbit</option>
                            <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                            <option value="Verifikasi Rekonsiliasi">Verifikasi Rekonsiliasi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase text-slate-400 mb-1">Kanal Penerimaan
                            BLU</label>
                        <select
                            class="w-full px-3 py-2 rounded-xl bg-white border border-[#E7D4C5] text-xs font-semibold">
                            <option>Semua Kanal</option>
                            <option>VA Bank Mandiri BLU</option>
                            <option>VA BNI BLU Terpadu</option>
                            <option>QRIS Dinamis BLU</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" onclick="applyPimpinanFilters()"
                            class="flex-1 py-2 px-4 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-bold transition">
                            Terapkan
                        </button>
                        <button type="button" onclick="resetPimpinanFilters()"
                            class="py-2 px-3 rounded-xl text-xs font-semibold text-slate-500 hover:text-slate-800">
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- TREASURY TRANSACTIONS TABLE -->
            <section class="bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
                <div
                    class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="font-extrabold text-slate-900">Daftar Transaksi Perbendaharaan</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">126
                            Data</span>
                    </div>
                    <div class="flex items-center gap-4 text-[11px] text-slate-500">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-[#04786B]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#04786B]"></span> Sinkronisasi Bank Mandiri BLU
                            Real-time
                        </span>
                        <span>SP2D Terintegrasi</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr
                                class="border-b border-slate-100 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 bg-[#FCF9F6]">
                                <th class="py-3.5 px-5">ID Transaksi / Waktu</th>
                                <th class="py-3.5 px-4">Nama Pemesan &amp; Institusi</th>
                                <th class="py-3.5 px-4">Kategori Layanan</th>
                                <th class="py-3.5 px-4">Kanal Penerimaan</th>
                                <th class="py-3.5 px-4 text-right">Nominal Tarif</th>
                                <th class="py-3.5 px-5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @php
                                $treasuryRows = [
                                    ['id' => '#PNJ-2025-0891', 'waktu' => '24 Des 2025 • 14:32 WIB', 'pemesan' => 'PT Rekayasa Teknologi Nusantara', 'layanan' => 'Layanan Pengujian Getaran Turbin Turbomachine', 'tipe' => 'Perusahaan Swasta Nasional', 'kat' => 'Jasa Pengujian Lab', 'kanal' => 'VA Mandiri BLU 89211-0029-4112', 'nom' => 'Rp 14.430.000', 'ket' => 'Termasuk PPN 11%', 'status' => 'Lunas & BAST Terbit'],
                                    ['id' => '#PNJ-2025-0890', 'waktu' => '24 Des 2025 • 11:15 WIB', 'pemesan' => 'Dinas Perhubungan Provinsi DKI', 'layanan' => 'Sertifikasi Kalibrasi Sensor Trafik Cerdas', 'tipe' => 'Instansi Pemerintah', 'kat' => 'Sertifikasi Vokasi', 'kanal' => 'Transfer SPK Pemda Giro BLU 157-0091-2', 'nom' => 'Rp 38.500.000', 'ket' => 'Tahap 1 / SPK 2025', 'status' => 'Lunas & BAST Terbit'],
                                    ['id' => '#PNJ-2025-0889', 'waktu' => '23 Des 2025 • 16:40 WIB', 'pemesan' => 'PT Agritech Solusi Mandiri', 'layanan' => 'Lisensi Paten Sensor Pengering Gabah Cepat', 'tipe' => 'Perusahaan Swasta Nasional', 'kat' => 'Inovasi Riset Vokasi', 'kanal' => 'VA Bank Mandiri BLU 89211-0033-9981', 'nom' => 'Rp 52.000.000', 'ket' => 'Lisensi Tahun ke-1', 'status' => 'Lunas & BAST Terbit'],
                                    ['id' => '#PNJ-2025-0888', 'waktu' => '23 Des 2025 • 09:12 WIB', 'pemesan' => 'Ir. Bambang Wicaksono, M.T.', 'layanan' => 'Uji Komposisi Material Komposit Ringan', 'tipe' => 'Peneliti Independen', 'kat' => 'Jasa Pengujian Lab', 'kanal' => 'QRIS Dinamis Invoice INV-888-PNJ', 'nom' => 'Rp 4.750.000', 'ket' => 'Batas bayar: 24 Jam', 'status' => 'Menunggu Pembayaran'],
                                    ['id' => '#PNJ-2025-0887', 'waktu' => '22 Des 2025 • 17:50 WIB', 'pemesan' => 'CV Graha Presisi Elektronika', 'layanan' => 'Kalibrasi Osiloskop & Spektrum Frekuensi', 'tipe' => 'Perusahaan Swasta Nasional', 'kat' => 'Jasa Pengujian Lab', 'kanal' => 'VA Bank Mandiri BLU 89211-0044-1234', 'nom' => 'Rp 8.250.000', 'ket' => 'Dana masuk mutasi', 'status' => 'Verifikasi Rekonsiliasi'],
                                    ['id' => '#PNJ-2025-0886', 'waktu' => '22 Des 2025 • 10:05 WIB', 'pemesan' => 'Politeknik Manufaktur Astra', 'layanan' => 'Paket Sertifikasi Pemrograman CNC 5-Axis', 'tipe' => 'Institusi Pendidikan Vokasi', 'kat' => 'Sertifikasi Vokasi', 'kanal' => 'VA BNI BLU Terpadu 98812-4410-0922', 'nom' => 'Rp 26.000.000', 'ket' => '20 Peserta Sertifikasi', 'status' => 'Lunas & BAST Terbit'],
                                    ['id' => '#PNJ-2025-0885', 'waktu' => '21 Des 2025 • 15:20 WIB', 'pemesan' => 'PT Pupuk Kujang Cikampek', 'layanan' => 'Analisis Emisi dan Limbah Pabrik Terpadu', 'tipe' => 'BUMN / Korporasi Industri', 'kat' => 'Jasa Pengujian Lab', 'kanal' => 'VA Mandiri BLU 89211-0077-8812', 'nom' => 'Rp 64.800.000', 'ket' => 'SPK Kontrak Kerjasama', 'status' => 'Lunas & BAST Terbit'],
                                    ['id' => '#PNJ-2025-0884', 'waktu' => '21 Des 2025 • 08:30 WIB', 'pemesan' => 'Dr. Ratna Sari Dewi', 'layanan' => 'Pengujian Kompatibilitas Elektromagnetik (EMC)', 'tipe' => 'Personal / Peneliti Tamu', 'kat' => 'Jasa Pengujian Lab', 'kanal' => 'QRIS Dinamis Invoice INV-884-PNJ', 'nom' => 'Rp 5.200.000', 'ket' => 'Menunggu Bayar', 'status' => 'Menunggu Pembayaran'],
                                    ['id' => '#PNJ-2025-0883', 'waktu' => '20 Des 2025 • 13:10 WIB', 'pemesan' => 'PT Barata Indonesia (Persero)', 'layanan' => 'Uji Metalografi Sambungan Las Tekanan Tinggi', 'tipe' => 'BUMN Manufaktur', 'kat' => 'Jasa Pengujian Lab', 'kanal' => 'VA Mandiri BLU 89211-0081-3490', 'nom' => 'Rp 21.500.000', 'ket' => 'Lunas Penuh', 'status' => 'Lunas & BAST Terbit'],
                                    ['id' => '#PNJ-2025-0882', 'waktu' => '19 Des 2025 • 11:45 WIB', 'pemesan' => 'Institut Teknologi Del', 'layanan' => 'Konsultasi Rancang Bangun IoT Agrikultur', 'tipe' => 'Institusi Pendidikan Tinggi', 'kat' => 'Inovasi Riset Vokasi', 'kanal' => 'VA Bank Mandiri BLU 89211-0099-1088', 'nom' => 'Rp 18.000.000', 'ket' => 'Fasilitasi Riset Bersama', 'status' => 'Lunas & BAST Terbit'],
                                ];
                              @endphp

                            @foreach ($treasuryRows as $row)
                                <tr data-kat="{{ $row['kat'] }}" data-status="{{ $row['status'] }}"
                                    class="trx-row hover:bg-[#FCF9F6] transition align-top">
                                    <td class="py-4 px-5 whitespace-nowrap">
                                        <div class="font-mono font-extrabold text-[#04786B]">{{ $row['id'] }}</div>
                                        <div class="text-[10px] text-slate-400 mt-1">{{ $row['waktu'] }}</div>
                                    </td>
                                    <td class="py-4 px-4 max-w-[230px]">
                                        <div class="font-extrabold text-slate-900">{{ $row['pemesan'] }}</div>
                                        <div class="text-[11px] text-slate-600 mt-0.5 leading-snug">{{ $row['layanan'] }}
                                        </div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $row['tipe'] }}</div>
                                    </td>
                                    <td class="py-4 px-4 font-bold text-[#04786B] whitespace-nowrap">{{ $row['kat'] }}</td>
                                    <td class="py-4 px-4 text-[11px] text-slate-600 max-w-[160px]">{{ $row['kanal'] }}</td>
                                    <td class="py-4 px-4 text-right whitespace-nowrap">
                                        <div class="font-extrabold text-slate-900">{{ $row['nom'] }}</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $row['ket'] }}</div>
                                    </td>
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        @if ($row['status'] === 'Lunas & BAST Terbit')
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">
                                                <i data-lucide="badge-check" class="w-3.5 h-3.5"></i> Lunas &amp; BAST Terbit
                                            </span>
                                        @elseif ($row['status'] === 'Menunggu Pembayaran')
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 text-[10px] font-bold">
                                                <i data-lucide="hourglass" class="w-3.5 h-3.5"></i> Menunggu Pembayaran
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-sky-50 text-sky-800 text-[10px] font-bold">
                                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Verifikasi Rekonsiliasi
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div
                    class="px-6 py-4 bg-[#FCF9F6] border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
                    <span>Menampilkan <strong class="text-slate-800">1 - 10</strong> dari <strong
                            class="text-slate-800">126</strong> transaksi terverifikasi</span>
                    <div class="flex items-center gap-1.5">
                        <span class="px-2.5 py-1 text-slate-400">Sebelumnya</span>
                        <span
                            class="w-7 h-7 rounded-lg bg-[#04786B] text-white font-bold flex items-center justify-center">1</span>
                        <button type="button" class="w-7 h-7 rounded-lg hover:bg-slate-200 font-semibold">2</button>
                        <button type="button" class="w-7 h-7 rounded-lg hover:bg-slate-200 font-semibold">3</button>
                        <span>...</span>
                        <button type="button" class="w-7 h-7 rounded-lg hover:bg-slate-200 font-semibold">13</button>
                        <button type="button"
                            class="px-2.5 py-1 font-semibold text-slate-700 hover:text-[#04786B]">Selanjutnya</button>
                    </div>
                </div>
            </section>

            <!-- Bottom Validation Banner -->
            <div
                class="bg-white rounded-2xl p-4 sm:p-5 border border-[#F0E2D6] shadow-2xs flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <div class="text-xs font-extrabold text-slate-900">Validasi Buku Kas Umum &amp; Rekonsiliasi BLU
                        </div>
                        <div class="text-[11px] text-slate-500">
                            Semua transaksi tercatat secara otomatis di Kas Rekening BLU Politeknik Negeri Jakarta dan
                            dipantau oleh Dewan Pengawas BLU.
                        </div>
                    </div>
                </div>

                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#E6F4F1] text-[#04786B] text-xs font-extrabold shrink-0">
                    <i data-lucide="check-square" class="w-4 h-4"></i>
                    Status Rekonsiliasi: 98.7% Selaras
                </span>
            </div>

        </main>

        <!-- FOOTER -->
        <footer
            class="bg-white border-t border-[#EAD9CA] px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-400">
            <span>&copy; 2025 Politeknik Negeri Jakarta &bull; Dasbor Pimpinan PNJ Prime</span>
            <span>Tata Kelola Tarif Layanan Badan Layanan Umum</span>
        </footer>
    </div>

    <script>
        lucide.createIcons();

        function filterPimpinanTable(q) {
            const term = q.toLowerCase();
            document.querySelectorAll('.trx-row').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        }

        function applyPimpinanFilters() {
            const cat = document.getElementById('trxCatSelect').value;
            const st = document.getElementById('trxStatusSelect').value;
            const q = document.getElementById('trxSearchInput').value.toLowerCase();

            document.querySelectorAll('.trx-row').forEach(row => {
                const matchCat = !cat || row.dataset.kat === cat;
                const matchSt = !st || row.dataset.status === st;
                const matchQ = !q || row.textContent.toLowerCase().includes(q);
                row.style.display = (matchCat && matchSt && matchQ) ? '' : 'none';
            });
        }

        function resetPimpinanFilters() {
            document.getElementById('trxCatSelect').value = '';
            document.getElementById('trxStatusSelect').value = '';
            document.getElementById('trxSearchInput').value = '';
            applyPimpinanFilters();
        }
    </script>
</body>

</html>