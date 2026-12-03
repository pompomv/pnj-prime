<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Riwayat Pengajuan Inovasi - PNJ Prime</title>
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
    <aside
        class="w-64 bg-[#F9EFE6] border-r border-[#EAD9CA] flex flex-col justify-between shrink-0 sticky top-0 h-screen">
        <div class="p-5 space-y-6">
            <a href="{{ url('/beranda') }}" class="flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-xl bg-[#04786B] text-white font-extrabold text-sm flex items-center justify-center shadow-2xs">
                    P
                </div>
                <div>
                    <div class="text-sm font-extrabold text-slate-900 leading-none">PNJ Prime</div>
                    <div class="text-[9px] font-bold tracking-wider uppercase text-slate-400 mt-1">Research Office</div>
                </div>
            </a>

            <nav class="space-y-1.5 text-xs font-semibold">
                <a href="{{ url('/preview-dashboard/pengaju') }}"
                    class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80 hover:text-[#04786B] transition">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 text-slate-400"></i>
                    <span>Dasbor</span>
                </a>

                <a href="{{ url('/preview-dashboard/pengaju/ajukan') }}"
                    class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80 hover:text-[#04786B] transition">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-slate-400"></i>
                    <span>Ajukan Inovasi</span>
                </a>

                <a href="{{ url('/preview-dashboard/pengaju/riwayat') }}"
                    class="flex items-center gap-3 px-3.5 py-3 rounded-xl bg-[#04786B] text-white font-bold shadow-xs">
                    <i data-lucide="history" class="w-4 h-4"></i>
                    <span>Riwayat Pengajuan</span>
                </a>
            </nav>
        </div>

        <div class="p-4">
            <div class="p-3 rounded-2xl bg-white border border-[#EAD9CA] flex items-center gap-3 shadow-2xs">
                <div
                    class="w-9 h-9 rounded-full bg-[#04786B] text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                    AS
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-extrabold text-slate-900 truncate">Dr. Aris Sudarsono</div>
                    <div class="text-[10px] text-slate-500">Peneliti Utama</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- RIGHT MAIN CONTENT -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER -->
        <header
            class="h-16 bg-[#FBF0E6]/95 backdrop-blur border-b border-[#EAD9CA] px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="relative w-full max-w-sm">
                <input type="text" onkeyup="filterArsipTable(this.value)" placeholder="Cari judul atau kode inovasi..."
                    class="w-full pl-9 pr-4 py-2 rounded-xl bg-white border border-[#EAD9CA] text-xs focus:outline-none focus:border-[#04786B]" />
                <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            </div>

            <div class="flex items-center gap-3">
                <button type="button" class="p-2 rounded-xl bg-white border border-[#EAD9CA] text-slate-600">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                </button>
                <div class="flex items-center gap-2.5 pl-2 border-l border-[#EAD9CA]">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-extrabold text-slate-900">Dr. Aris Sudarsono</div>
                        <div class="text-[10px] text-slate-500">Peneliti Utama</div>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-[#04786B] text-white flex items-center justify-center">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </div>
                </div>
            </div>
        </header>

        <!-- MAIN BODY -->
        <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">

            <!-- Heading & Mini Counters -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <div class="space-y-1">
                    <nav class="flex items-center gap-1.5 text-[11px] text-slate-500 font-medium">
                        <a href="{{ url('/preview-dashboard/pengaju') }}" class="hover:text-[#04786B]">Portal Riset
                            Internal</a>
                        <span>&gt;</span>
                        <span class="text-[#04786B] font-bold">Riwayat Pengajuan</span>
                    </nav>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Riwayat Pengajuan &amp; Arsip Inovasi
                    </h1>
                    <p class="text-xs text-slate-600">
                        Daftar lengkap seluruh invensi teknologi terapan yang telah Anda ajukan beserta catatan kurator,
                        berita acara, dan progres sertifikasi HAKI.
                    </p>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <div class="px-4 py-2.5 rounded-2xl bg-white border border-[#F0E2D6] text-center shadow-2xs">
                        <div class="text-[9px] font-bold uppercase text-slate-400">Total Usulan</div>
                        <div class="text-base font-extrabold text-slate-900">8</div>
                    </div>
                    <div class="px-4 py-2.5 rounded-2xl bg-white border border-[#F0E2D6] text-center shadow-2xs">
                        <div class="text-[9px] font-bold uppercase text-slate-400">Terpublikasi</div>
                        <div class="text-base font-extrabold text-[#04786B]">5</div>
                    </div>
                    <div class="px-4 py-2.5 rounded-2xl bg-white border border-[#F0E2D6] text-center shadow-2xs">
                        <div class="text-[9px] font-bold uppercase text-slate-400">Dalam Proses</div>
                        <div class="text-base font-extrabold text-amber-600">3</div>
                    </div>
                </div>
            </div>

            <!-- Filter Tabs & Action Bar -->
            <div class="bg-white rounded-3xl p-5 border border-[#F0E2D6] shadow-2xs space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-1.5 text-xs">
                        <button type="button" onclick="filterArsipStatus('all', this)"
                            class="arsip-tab px-3.5 py-1.5 rounded-xl bg-[#04786B] text-white font-bold">Semua Usulan
                            (8)</button>
                        <button type="button" onclick="filterArsipStatus('menunggu', this)"
                            class="arsip-tab px-3.5 py-1.5 rounded-xl bg-[#FCF6F0] text-slate-600 font-semibold">Menunggu
                            Verifikasi (2)</button>
                        <button type="button" onclick="filterArsipStatus('revisi', this)"
                            class="arsip-tab px-3.5 py-1.5 rounded-xl bg-[#FCF6F0] text-slate-600 font-semibold">Butuh
                            Revisi (1)</button>
                        <button type="button" onclick="filterArsipStatus('lolos', this)"
                            class="arsip-tab px-3.5 py-1.5 rounded-xl bg-[#FCF6F0] text-slate-600 font-semibold">Lolos
                            Kurasi &amp; Komersialisasi (5)</button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative flex-1 min-w-[240px]">
                        <input type="text" onkeyup="filterArsipTable(this.value)"
                            placeholder="Cari berdasarkan judul invensi, ID (#PNJ-INV-...), atau nama produk..."
                            class="w-full pl-9 pr-4 py-2 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] text-xs focus:outline-none focus:border-[#04786B]" />
                        <i data-lucide="search"
                            class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    </div>

                    <select
                        class="px-3.5 py-2 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] text-xs font-semibold text-slate-700">
                        <option>Tahun Sidang: Semua</option>
                        <option>2025/2026</option>
                        <option>2024/2025</option>
                    </select>

                    <select
                        class="px-3.5 py-2 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] text-xs font-semibold text-slate-700">
                        <option>Semua Tingkat TRL</option>
                        <option>TRL 5</option>
                        <option>TRL 6</option>
                        <option>TRL 7 - 8</option>
                    </select>

                    <a href="{{ url('/preview-dashboard/pengaju/ajukan') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold shadow-2xs transition">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Ajukan Inovasi</span>
                    </a>
                </div>
            </div>

            <!-- ARCHIVE TABLE -->
            <section class="bg-white rounded-3xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr
                                class="border-b border-slate-100 text-[10px] font-extrabold uppercase tracking-wider text-slate-400 bg-[#FCF9F6]">
                                <th class="py-3.5 px-6">Kode &amp; Judul Invensi</th>
                                <th class="py-3.5 px-4">Laboratorium / Jurusan</th>
                                <th class="py-3.5 px-4">Kesiapterapan</th>
                                <th class="py-3.5 px-4">Dokumen HAKI</th>
                                <th class="py-3.5 px-4">Update Terakhir</th>
                                <th class="py-3.5 px-4">Status Kurasi</th>
                                <th class="py-3.5 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @php
                                $archives = [
                                    ['id' => '#PNJ-INV-2025-042', 'judul' => 'Sistem IoT Monitoring Getaran Mesin Presisi', 'tgl' => '24 Oktober 2025', 'lab' => 'Lab. Manufaktur Cerdas', 'jur' => 'Teknik Mesin', 'trl' => 'TRL 6 (Uji Nyata)', 'haki' => 'Paten Sederhana', 'no_haki' => 'S00202508912', 'upd' => '27 Okt 2025', 'cat' => 'lolos', 'status' => 'Lolos Kurasi & Komersialisasi'],
                                    ['id' => '#PNJ-INV-2025-048', 'judul' => 'Alat Uji Emisi Portabel Skala Industri Ringan', 'tgl' => '02 November 2025', 'lab' => 'Lab. Konversi Energi', 'jur' => 'Teknik Elektro', 'trl' => 'TRL 5 (Lab Relevan)', 'haki' => 'Hak Cipta Software', 'no_haki' => 'EC00202591120', 'upd' => '03 Nov 2025', 'cat' => 'menunggu', 'status' => 'Menunggu Telaah Ahli'],
                                    ['id' => '#PNJ-INV-2025-039', 'judul' => 'Smart Microgrid Controller Tenaga Surya Kampus', 'tgl' => '18 Oktober 2025', 'lab' => 'Lab. Otomasi & Daya', 'jur' => 'Teknik Elektro', 'trl' => 'TRL 6 (Prototipe)', 'haki' => 'Paten Biasa (Pending)', 'no_haki' => 'P00202504128', 'upd' => '01 Nov 2025', 'cat' => 'revisi', 'status' => 'Butuh Revisi Berkas TRL'],
                                    ['id' => '#PNJ-INV-2025-031', 'judul' => 'Modul Pelatihan PLC Vokasi Terintegrasi SCADA', 'tgl' => '08 Oktober 2025', 'lab' => 'Lab. Komputer Terapan', 'jur' => 'Teknik Informatika', 'trl' => 'TRL 7 (Operasional)', 'haki' => 'Hak Cipta Modul & HMI', 'no_haki' => 'EC00202577109', 'upd' => '19 Okt 2025', 'cat' => 'lolos', 'status' => 'Lolos Kurasi & Komersialisasi'],
                                    ['id' => '#PNJ-INV-2025-024', 'judul' => 'Mesin Pencetak Briket Biomassa Otomatis', 'tgl' => '15 September 2025', 'lab' => 'Lab. Rekayasa Alat Berat', 'jur' => 'Teknik Mesin', 'trl' => 'TRL 8 (Siap Rilis)', 'haki' => 'Desain Industri', 'no_haki' => 'A00202501928', 'upd' => '25 Sep 2025', 'cat' => 'lolos', 'status' => 'Terpublikasi di Katalog'],
                                    ['id' => '#PNJ-INV-2025-019', 'judul' => 'Sensor Pengering Gabah Cepat Berbasis Mikrokontroler', 'tgl' => '04 September 2025', 'lab' => 'Lab. Instrumentasi Industri', 'jur' => 'Teknik Elektro', 'trl' => 'TRL 7 (Operasional)', 'haki' => 'Paten Sederhana', 'no_haki' => 'S00202504411', 'upd' => '14 Sep 2025', 'cat' => 'lolos', 'status' => 'Terpublikasi di Katalog'],
                                ];
                              @endphp

                            @foreach ($archives as $arc)
                                <tr data-cat="{{ $arc['cat'] }}" class="arsip-row hover:bg-[#FCF9F6] transition">
                                    <td class="py-4 px-6 max-w-xs">
                                        <div class="font-mono text-[10px] font-extrabold text-[#04786B]">{{ $arc['id'] }}
                                        </div>
                                        <div class="font-extrabold text-slate-900 mt-0.5">{{ $arc['judul'] }}</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">Diajukan: {{ $arc['tgl'] }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-slate-800">{{ $arc['lab'] }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $arc['jur'] }}</div>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span
                                            class="px-2.5 py-1 rounded-lg bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">
                                            {{ $arc['trl'] }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <div class="font-bold text-slate-800">{{ $arc['haki'] }}</div>
                                        <div class="text-[10px] font-mono text-slate-400">{{ $arc['no_haki'] }}</div>
                                    </td>
                                    <td class="py-4 px-4 text-slate-600 whitespace-nowrap">{{ $arc['upd'] }}</td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        @if ($arc['cat'] === 'lolos')
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#04786B]"></span> {{ $arc['status'] }}
                                            </span>
                                        @elseif ($arc['cat'] === 'menunggu')
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 text-[10px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> {{ $arc['status'] }}
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 text-rose-700 text-[10px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> {{ $arc['status'] }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-right whitespace-nowrap">
                                        @if ($arc['cat'] === 'revisi')
                                            <a href="{{ url('/preview-dashboard/pengaju/ajukan') }}"
                                                class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-[11px] font-extrabold transition">
                                                Edit Usulan
                                            </a>
                                        @else
                                            <button type="button"
                                                onclick="alert('Detail Arsip {{ $arc['id'] }}: {{ $arc['judul'] }} — Status: {{ $arc['status'] }}')"
                                                class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-white border border-[#E7D4C5] hover:bg-[#FCF6F0] text-[11px] font-bold text-slate-700 transition">
                                                Detail
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div
                    class="px-6 py-3.5 bg-[#FCF9F6] border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                    <span>Menampilkan 1 - 6 dari 8 inovasi terdaftar</span>
                    <div class="flex items-center gap-1.5">
                        <span
                            class="w-7 h-7 rounded-lg bg-[#04786B] text-white font-bold flex items-center justify-center">1</span>
                        <button type="button" class="w-7 h-7 rounded-lg hover:bg-slate-200 font-semibold">2</button>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <script>
        lucide.createIcons();

        function filterArsipTable(q) {
            const term = q.toLowerCase();
            document.querySelectorAll('.arsip-row').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        }

        function filterArsipStatus(cat, btn) {
            document.querySelectorAll('.arsip-tab').forEach(t => {
                t.classList.remove('bg-[#04786B]', 'text-white', 'font-bold');
                t.classList.add('bg-[#FCF6F0]', 'text-slate-600', 'font-semibold');
            });
            btn.classList.remove('bg-[#FCF6F0]', 'text-slate-600', 'font-semibold');
            btn.classList.add('bg-[#04786B]', 'text-white', 'font-bold');

            document.querySelectorAll('.arsip-row').forEach(row => {
                row.style.display = (cat === 'all' || row.dataset.cat === cat) ? '' : 'none';
            });
        }
    </script>
</body>

</html>