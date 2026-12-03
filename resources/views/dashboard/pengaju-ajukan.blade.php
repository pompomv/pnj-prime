<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pengajuan Usulan Inovasi Baru - PNJ Prime</title>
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
                    <div class="text-[10px] text-slate-500 mt-0.5">Portal Riset Internal</div>
                </div>
            </a>

            <div>
                <div class="px-3 mb-2 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Menu Utama
                </div>
                <nav class="space-y-1.5 text-xs font-semibold">
                    <a href="{{ url('/preview-dashboard/pengaju') }}"
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80 hover:text-[#04786B] transition">
                        <i data-lucide="layout-grid" class="w-4 h-4 text-slate-400"></i>
                        <span>Dasbor Utama</span>
                    </a>

                    <a href="{{ url('/preview-dashboard/pengaju/ajukan') }}"
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl bg-[#04786B] text-white font-bold shadow-xs">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <span>Ajukan Inovasi</span>
                    </a>

                    <a href="{{ url('/preview-dashboard/pengaju/riwayat') }}"
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80 hover:text-[#04786B] transition">
                        <i data-lucide="folder-clock" class="w-4 h-4 text-slate-400"></i>
                        <span>Riwayat Pengajuan</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Bottom Researcher Profile -->
        <div class="p-4">
            <div class="p-3 rounded-2xl bg-white border border-[#EAD9CA] flex items-center gap-3 shadow-2xs">
                <div class="w-9 h-9 rounded-xl bg-[#04786B] text-white flex items-center justify-center shrink-0">
                    <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-extrabold text-slate-900 truncate">Dr. Aris Sudarsono</div>
                    <div class="text-[10px] text-slate-500">Peneliti Utama</div>
                    <div class="text-[9px] font-extrabold text-[#04786B] mt-0.5">Academic Tier 1 &bull; 2025</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- RIGHT MAIN AREA -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- TOP HEADER -->
        <header
            class="h-16 bg-[#FBF0E6]/95 backdrop-blur border-b border-[#EAD9CA] px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="relative w-full max-w-sm">
                <input type="text" placeholder="Cari judul riset, nomor inovasi, atau pengkaji..."
                    class="w-full pl-9 pr-4 py-2 rounded-xl bg-white border border-[#EAD9CA] text-xs focus:outline-none focus:border-[#04786B]" />
                <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
            </div>

            <div class="flex items-center gap-3">
                <button type="button"
                    class="p-2 rounded-xl bg-white border border-[#EAD9CA] text-slate-600 hover:text-[#04786B]">
                    <i data-lucide="bell" class="w-4 h-4"></i>
                </button>

                <div class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-white border border-[#EAD9CA]">
                    <div class="w-7 h-7 rounded-lg bg-[#04786B] text-white flex items-center justify-center">
                        <i data-lucide="user" class="w-3.5 h-3.5"></i>
                    </div>
                    <div class="hidden sm:block text-left">
                        <div class="text-[11px] font-extrabold text-slate-900 leading-none">Dr. Aris Sudarsono</div>
                        <div class="text-[9px] text-slate-400 mt-0.5">NIP 197805122002121001</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">

            <!-- Breadcrumb & Top Info -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <nav class="flex items-center gap-1.5 text-[11px] text-slate-500 font-medium">
                    <a href="{{ url('/beranda') }}" class="inline-flex items-center gap-1 hover:text-[#04786B]">
                        <i data-lucide="home" class="w-3 h-3"></i> Beranda
                    </a>
                    <span>/</span>
                    <a href="{{ url('/preview-dashboard/pengaju') }}" class="hover:text-[#04786B]">Portal Riset
                        Internal</a>
                    <span>/</span>
                    <span class="text-[#04786B] font-bold">Ajukan Inovasi</span>
                </nav>

                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-[#EAD9CA] text-[10px] font-extrabold text-slate-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#04786B]"></span>
                    Tahun Anggaran Berjalan: 2025/2026 Batch II
                </span>
            </div>

            <!-- Hero Banner -->
            <div class="rounded-3xl bg-gradient-to-r from-[#F3E2D2] to-[#E2ECE8] border border-[#E5D3C3] p-6 sm:p-7">
                <span
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/80 text-[#04786B] text-[10px] font-extrabold uppercase tracking-wider">
                    <i data-lucide="flask-conical" class="w-3 h-3"></i>
                    Direktorat Inkubasi &amp; Hilirisasi Hasil Riset
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Pengajuan Usulan Inovasi Baru</h1>
                <p class="text-xs text-slate-600 mt-1 max-w-2xl">
                    Lengkapi informasi invensi teknologi terapan, data kesiapan teknologi (TRL), dan dokumen pendukung
                    sebelum ditinjau tim kurasi dan inkubasi PNJ.
                </p>
            </div>

            <!-- 2-COLUMN FORM LAYOUT -->
            <form
                onsubmit="event.preventDefault(); alert('Usulan inovasi berhasil dikirim ke Tim Kurasi P3M PNJ!'); window.location.href='{{ url('/preview-dashboard/pengaju/riwayat') }}';"
                class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- Left 8 Columns: 3 Steps -->
                <div class="lg:col-span-8 space-y-6">

                    <!-- STEP 1 -->
                    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-[#F0E2D6] shadow-2xs space-y-5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <span
                                    class="w-7 h-7 rounded-full bg-[#04786B] text-white text-xs font-extrabold flex items-center justify-center">1</span>
                                <div>
                                    <h2 class="text-base font-extrabold text-slate-900">Informasi Utama Invensi</h2>
                                    <p class="text-[11px] text-slate-500">Identitas dasar proposal rancang bangun atau
                                        rekayasa terapan.</p>
                                </div>
                            </div>
                            <span
                                class="px-2.5 py-0.5 rounded bg-[#FCF6F0] text-[9px] font-extrabold uppercase text-slate-500 border border-[#EFE0D3]">
                                Wajib Diisi
                            </span>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-extrabold text-slate-800">Judul Inovasi Terapan <span
                                        class="text-rose-500">*</span></label>
                                <span id="judulCounter" class="text-[10px] text-slate-400">0 / 120 Karakter</span>
                            </div>
                            <input type="text" required maxlength="120"
                                oninput="document.getElementById('judulCounter').textContent = this.value.length + ' / 120 Karakter'"
                                placeholder="Contoh: Sistem IoT Monitoring Getaran Mesin Presisi Berbasis AI"
                                class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] text-xs focus:outline-none focus:border-[#04786B]" />
                            <p class="text-[10px] text-slate-400 mt-1">Gunakan judul lugas, deskriptif, dan
                                merepresentasikan fungsi komersial produk.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-extrabold text-slate-800 mb-1.5">Rumpun Keahlian /
                                    Bidang <span class="text-rose-500">*</span></label>
                                <select
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] text-xs font-semibold text-slate-700">
                                    <option>Pilih Rumpun Keahlian...</option>
                                    <option>Teknik Mesin &amp; Manufaktur</option>
                                    <option>Teknik Elektro &amp; Otomasi</option>
                                    <option>Teknik Informatika &amp; Komputer</option>
                                    <option>Teknik Sipil &amp; Konstruksi</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-extrabold text-slate-800 mb-1.5">Estimasi Kesiapan
                                    Terapan (TRL) <span class="text-rose-500">*</span></label>
                                <select
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] text-xs font-semibold text-slate-700">
                                    <option>Pilih Tingkat TRL...</option>
                                    <option>TRL 5 - Validasi Komponen Lab</option>
                                    <option>TRL 6 - Prototipe Lingkungan Relevan</option>
                                    <option>TRL 7 - Demonstrasi Operasional</option>
                                    <option>TRL 8 - Siap Komersialisasi</option>
                                </select>
                            </div>
                        </div>

                        <!-- Status HAKI Radio Cards -->
                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-2">Status Kekayaan Intelektual
                                / HAKI</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label
                                    class="flex items-start gap-2.5 p-3 rounded-xl bg-[#FCF6F0] border border-[#04786B] cursor-pointer">
                                    <input type="radio" name="haki" checked class="mt-0.5 accent-[#04786B]" />
                                    <div>
                                        <div class="text-xs font-extrabold text-slate-900">Terdaftar Paten
                                            (Granted/Pending)</div>
                                        <div class="text-[10px] text-slate-500">Paten Sederhana / Paten Biasa DJKI</div>
                                    </div>
                                </label>

                                <label
                                    class="flex items-start gap-2.5 p-3 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] cursor-pointer">
                                    <input type="radio" name="haki" class="mt-0.5 accent-[#04786B]" />
                                    <div>
                                        <div class="text-xs font-extrabold text-slate-900">Hak Cipta Perangkat Lunak
                                        </div>
                                        <div class="text-[10px] text-slate-500">Source code &amp; buku manual operasi
                                        </div>
                                    </div>
                                </label>

                                <label
                                    class="flex items-start gap-2.5 p-3 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] cursor-pointer">
                                    <input type="radio" name="haki" class="mt-0.5 accent-[#04786B]" />
                                    <div>
                                        <div class="text-xs font-extrabold text-slate-900">Desain Industri Terapan</div>
                                        <div class="text-[10px] text-slate-500">Bentuk ergonomis, casing, tata letak
                                        </div>
                                    </div>
                                </label>

                                <label
                                    class="flex items-start gap-2.5 p-3 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] cursor-pointer">
                                    <input type="radio" name="haki" class="mt-0.5 accent-[#04786B]" />
                                    <div>
                                        <div class="text-xs font-extrabold text-slate-900">Tahap Penelusuran
                                            State-of-Art</div>
                                        <div class="text-[10px] text-slate-500">Memerlukan asistensi Sentra HKI PNJ
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 2 -->
                    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-[#F0E2D6] shadow-2xs space-y-5">
                        <div class="flex items-center gap-3">
                            <span
                                class="w-7 h-7 rounded-full bg-[#04786B] text-white text-xs font-extrabold flex items-center justify-center">2</span>
                            <div>
                                <h2 class="text-base font-extrabold text-slate-900">Deskripsi Komprehensif &amp;
                                    Spesifikasi Teknis</h2>
                                <p class="text-[11px] text-slate-500">Jelaskan kebaruan (novelty), diferensiasi, dan
                                    estimasi biaya riset.</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-1.5">
                                Deskripsi Ringkas, Spesifikasi &amp; Keunggulan Produk <span
                                    class="text-rose-500">*</span>
                            </label>
                            <textarea rows="5" required
                                oninput="const w = this.value.trim() ? this.value.trim().split(/\s+/).length : 0; document.getElementById('wordCounter').textContent = w + ' Kata';"
                                placeholder="Uraikan:&#10;1. Latar belakang urgensi masalah industri/lapangan&#10;2. Spesifikasi teknis utama inovasi yang dikembangkan&#10;3. Keunggulan komparatif dibanding solusi yang ada di pasar&#10;4. Potensi hilirisasi dan target calon mitra industri..."
                                class="w-full px-4 py-3 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] text-xs focus:outline-none focus:border-[#04786B]"></textarea>
                            <div class="flex items-center justify-between text-[10px] text-slate-400 mt-1">
                                <span>Minimal 150 kata untuk mempercepat proses pra-kurasi reviewer.</span>
                                <span id="wordCounter" class="font-bold text-slate-600">0 Kata</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 mb-1.5">
                                Estimasi Biaya HPP Komponen &amp; Pengujian Laboratorium (Rp) <span
                                    class="text-rose-500">*</span>
                            </label>
                            <div
                                class="flex items-center rounded-xl border border-[#E7D4C5] bg-[#FCF9F6] overflow-hidden max-w-sm">
                                <span class="px-3.5 py-2.5 bg-[#F4EAE1] text-xs font-extrabold text-slate-600">Rp</span>
                                <input type="text" value="25.000.000"
                                    class="w-full px-3.5 py-2.5 bg-transparent text-xs font-bold text-slate-900 focus:outline-none" />
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1">Perkiraan total belanja bahan baku prototipe
                                serta biaya sewa instrumen uji presisi PNJ.</p>
                        </div>
                    </div>

                    <!-- STEP 3 -->
                    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-[#F0E2D6] shadow-2xs space-y-5">
                        <div class="flex items-center gap-3">
                            <span
                                class="w-7 h-7 rounded-full bg-[#04786B] text-white text-xs font-extrabold flex items-center justify-center">3</span>
                            <div>
                                <h2 class="text-base font-extrabold text-slate-900">Dokumen Pendukung &amp; Bukti
                                    Prototipe</h2>
                                <p class="text-[11px] text-slate-500">Unggah dokumen teknis, lembar hasil pengujian,
                                    atau visualisasi prototipe.</p>
                            </div>
                        </div>

                        <label
                            class="block border-2 border-dashed border-[#DFC7B4] bg-[#FCF6F0] hover:bg-[#F7EDE3] rounded-2xl p-7 text-center cursor-pointer transition">
                            <input type="file" class="hidden" multiple />
                            <div
                                class="w-10 h-10 rounded-full bg-white text-[#04786B] flex items-center justify-center mx-auto mb-2 shadow-2xs">
                                <i data-lucide="cloud-upload" class="w-5 h-5"></i>
                            </div>
                            <div class="text-xs font-extrabold text-slate-800">
                                Tarik &amp; Letakkan berkas di sini, atau <span class="text-[#04786B] underline">Pilih
                                    Berkas Komputer</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1">Format yang didukung: PDF, DOCX, JPG, PNG
                                (Maksimal 20 MB per file)</div>
                        </label>

                        <div class="space-y-2">
                            <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Berkas
                                Terlampir (2 File Siap Ditinjau)</div>

                            <div
                                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] text-xs">
                                <div class="flex items-center gap-2.5">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
                                        <i data-lucide="file-text" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800">Proposal_Teknis_Inovasi_Batch2.pdf</div>
                                        <div class="text-[10px] text-slate-400">3.4 MB &bull; Diunggah hari ini</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-[#04786B]">
                                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i> Terverifikasi
                                    </span>
                                    <button type="button"
                                        onclick="this.closest('.flex.items-center.justify-between').remove()"
                                        class="text-slate-400 hover:text-rose-600">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>

                            <div
                                class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] text-xs">
                                <div class="flex items-center gap-2.5">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
                                        <i data-lucide="image" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800">Foto_Prototipe_Fisik_Lab_Otomasi.png</div>
                                        <div class="text-[10px] text-slate-400">1.8 MB &bull; Resolusi 2400x1600px</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-[#04786B]">
                                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i> Terverifikasi
                                    </span>
                                    <button type="button"
                                        onclick="this.closest('.flex.items-center.justify-between').remove()"
                                        class="text-slate-400 hover:text-rose-600">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Submit Bar -->
                    <div
                        class="bg-[#F5E9DD] rounded-2xl p-5 border border-[#E7D4C5] flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-start gap-2.5 max-w-md text-[11px] text-slate-600">
                            <i data-lucide="shield-check" class="w-4 h-4 text-[#04786B] shrink-0 mt-0.5"></i>
                            <span>Dengan mengirimkan form ini, data invensi akan dienkripsi dan diproses di bawah
                                kepatuhan Kode Etik Peneliti PNJ.</span>
                        </div>

                        <div class="flex items-center gap-2.5">
                            <button type="button" onclick="alert('Disimpan sebagai draf pengajuan.')"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white border border-[#E7D4C5] text-xs font-extrabold text-slate-700 hover:bg-[#FCF6F0] transition">
                                <i data-lucide="bookmark" class="w-3.5 h-3.5 text-[#04786B]"></i>
                                <span>Simpan Sebagai Draf</span>
                            </button>
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold shadow-xs transition">
                                <span>Kirim Pengajuan Inovasi</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right 4 Columns: Lab Info Card -->
                <div class="lg:col-span-4 space-y-5">
                    <div class="bg-white rounded-3xl overflow-hidden border border-[#F0E2D6] shadow-2xs">
                        <div class="relative h-36 bg-slate-800">
                            <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=800&q=80"
                                alt="Lab Terpadu PNJ" class="w-full h-full object-cover opacity-80" />
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/30 to-transparent p-4 flex flex-col justify-end">
                                <span
                                    class="inline-block w-fit px-2 py-0.5 rounded bg-[#04786B] text-white text-[9px] font-extrabold uppercase">
                                    Lab Terpadu PNJ
                                </span>
                                <div class="text-sm font-extrabold text-white mt-1">Standardisasi Kesiapan Produk</div>
                            </div>
                        </div>
                        <div class="p-5 text-xs text-slate-600 leading-relaxed">
                            Setiap inovasi yang diajukan berkesempatan memperoleh akses pendanaan inkubasi <em>matching
                                fund</em> dan fasilitas uji sertifikasi industri terakreditasi KAN.
                        </div>
                    </div>
                </div>

            </form>
        </main>
    </div>

    <script>lucide.createIcons();</script>
</body>

</html>