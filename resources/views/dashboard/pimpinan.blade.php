<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Laporan Transaksi dan Analitik - PNJ Prime</title>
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

  <!-- LEFT SIDEBAR (WHITE PANEL) -->
  <aside class="w-64 bg-white border-r border-[#EAD9CA] flex flex-col justify-between shrink-0 sticky top-0 h-screen">
    <div class="p-5 space-y-6">
      <!-- Brand -->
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

      <!-- Sidebar Navigation -->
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

    <!-- Bottom Profile Card -->
    <div class="p-4 space-y-3">
      <div class="p-3 rounded-2xl bg-[#FCF5EE] border border-[#EFE0D3] flex items-center gap-3">
        <div
          class="w-9 h-9 rounded-full bg-[#E6EFEA] text-[#04786B] font-extrabold text-xs flex items-center justify-center shrink-0">
          HK
        </div>
        <div class="min-w-0">
          <div class="text-xs font-extrabold text-slate-900 truncate">
            {{ isset($user) ? $user->name : 'Prof. Hendra K.' }}
          </div>
          <div class="text-[10px] text-slate-500 truncate">Pimpinan / Kurator Utama</div>
        </div>
      </div>

      <a href="{{ url('/beranda') }}"
        class="flex items-center justify-center gap-1.5 py-2 rounded-xl text-[11px] font-semibold text-slate-500 hover:text-[#04786B] hover:bg-[#FAF4EE] transition">
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
        <span>Kembali ke Portal Utama</span>
      </a>
    </div>
  </aside>

  <!-- RIGHT MAIN CONTENT AREA -->
  <div class="flex-1 flex flex-col min-w-0 justify-between">

    <!-- TOP HEADER BAR -->
    <header
      class="h-16 bg-white/95 backdrop-blur border-b border-[#EAD9CA] px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
      <div class="text-sm font-extrabold text-slate-800">
        Sistem Tata Kelola Inovasi PNJ Prime
      </div>

      <div class="flex items-center gap-3">
        <form action="{{ url('/preview-dashboard/pimpinan/transaksi') }}" method="GET"
          class="relative hidden sm:block w-64">
          <input type="text" name="q" placeholder="Cari inovasi atau laporan..."
            class="w-full pl-9 pr-3.5 py-1.5 rounded-xl bg-[#FAF4EE] border border-[#E7D4C5] text-xs focus:outline-none focus:border-[#04786B]" />
          <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
        </form>

        <button type="button" onclick="alert('Semua laporan rekonsiliasi kas BLU hari ini sudah terverifikasi.')"
          class="relative p-2 rounded-xl hover:bg-[#FAF4EE] text-slate-600 transition">
          <i data-lucide="bell" class="w-4 h-4"></i>
          <span class="w-1.5 h-1.5 rounded-full bg-[#04786B] absolute top-2 right-2"></span>
        </button>
      </div>
    </header>

    <!-- DASHBOARD BODY -->
    <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">

      <!-- Page Title & Period Filter -->
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="space-y-1.5">
          <span
            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#04786B]"></span>
            Tata Kelola BLU PNJ
          </span>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Laporan Transaksi &amp; Analitik</h1>
          <p class="text-xs text-slate-500">
            Monitoring kinerja pendapatan rekening resmi BLU, transaksi komersial, dan utilisasi layanan riset PNJ
            Prime.
          </p>
        </div>

        <div>
          <select onchange="alert('Memuat data analitik untuk periode: ' + this.value)"
            class="px-3.5 py-2 rounded-xl bg-white border border-[#E7D4C5] text-xs font-bold text-slate-700 shadow-2xs focus:outline-none focus:border-[#04786B]">
            <option>Kuartal Berjalan (Q4 2025)</option>
            <option>Kuartal 3 (Jul - Sep 2025)</option>
            <option>Tahun Anggaran 2026</option>
          </select>
        </div>
      </div>

      <!-- 3 KPI SUMMARY CARDS -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Card 1 -->
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs space-y-3">
          <div class="flex items-start justify-between gap-2">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
              Total Pendapatan (Rekening Mandiri BLU)
            </span>
            <div class="w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
              <i data-lucide="landmark" class="w-4 h-4"></i>
            </div>
          </div>
          <div class="text-2xl font-extrabold text-slate-900">Rp 482.750.000</div>
          <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-[10px]">
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#E6F4F1] text-[#04786B] font-bold">
              &#8599; +18.4% vs periode lalu
            </span>
            <span class="text-slate-400">Penerimaan terverifikasi</span>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs space-y-3">
          <div class="flex items-start justify-between gap-2">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
              Total Transaksi Lunas
            </span>
            <div class="w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
              <i data-lucide="receipt" class="w-4 h-4"></i>
            </div>
          </div>
          <div class="flex items-baseline gap-1.5">
            <span class="text-2xl font-extrabold text-slate-900">126</span>
            <span class="text-xs font-semibold text-slate-500">Transaksi</span>
          </div>
          <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-[10px]">
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#E6F4F1] text-[#04786B] font-bold">
              &#10003; 98.5% akurasi rekonsiliasi
            </span>
            <span class="text-slate-400">Pesanan &amp; BAST terbit</span>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs space-y-3">
          <div class="flex items-start justify-between gap-2">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
              Jasa Pengujian Aktif
            </span>
            <div class="w-8 h-8 rounded-lg bg-[#FBECE0] text-[#8C5828] flex items-center justify-center shrink-0">
              <i data-lucide="flask-conical" class="w-4 h-4"></i>
            </div>
          </div>
          <div class="flex items-baseline gap-1.5">
            <span class="text-2xl font-extrabold text-slate-900">34</span>
            <span class="text-xs font-semibold text-slate-500">Layanan Lab</span>
          </div>
          <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-[10px]">
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#FBECE0] text-[#8C5828] font-bold">
              &#9201; 12 antrean pekan ini
            </span>
            <span class="text-slate-400">Utilisasi Lab Vokasi</span>
          </div>
        </div>
      </div>

      <!-- CHARTS ROW (2 COLUMNS: 7 + 5) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- Left Chart: Tren Transaksi Bulanan -->
        <div
          class="lg:col-span-7 bg-white rounded-2xl p-6 border border-[#F0E2D6] shadow-2xs flex flex-col justify-between space-y-4">
          <div class="flex flex-wrap items-start justify-between gap-2">
            <div>
              <h2 class="text-base font-extrabold text-slate-900">Tren Transaksi Bulanan (2025)</h2>
              <p class="text-[11px] text-slate-500">Volume transaksi dan akumulasi pendapatan kotor per bulan</p>
            </div>
            <div class="inline-flex items-center gap-1.5 text-[11px] font-bold text-slate-700">
              <span class="w-2.5 h-2.5 rounded-full bg-[#04786B]"></span>
              <span>Pendapatan Resmi (Juta Rp)</span>
            </div>
          </div>

          <!-- Interactive SVG Area Line Chart -->
          <div class="relative pt-8 pb-2">
            <!-- Floating Dark Tooltip -->
            <div
              class="absolute right-8 top-0 bg-slate-900 text-white px-3 py-1.5 rounded-xl shadow-md text-[10px] z-10">
              <div class="text-slate-400">November 2025</div>
              <div class="font-extrabold text-xs">Rp 84.500.000 (24 Transaksi)</div>
            </div>

            <svg viewBox="0 0 500 175" class="w-full h-44 overflow-visible">
              <defs>
                <linearGradient id="pnjAreaGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#04786B" stop-opacity="0.28" />
                  <stop offset="100%" stop-color="#04786B" stop-opacity="0.02" />
                </linearGradient>
              </defs>

              <!-- Horizontal Grid Lines & Y Labels -->
              <g class="text-[10px] fill-slate-400 font-medium">
                <text x="0" y="20">100M</text>
                <line x1="38" y1="16" x2="490" y2="16" stroke="#F1F5F9" stroke-dasharray="3 3" />

                <text x="5" y="52">75M</text>
                <line x1="38" y1="48" x2="490" y2="48" stroke="#F1F5F9" stroke-dasharray="3 3" />

                <text x="5" y="84">50M</text>
                <line x1="38" y1="80" x2="490" y2="80" stroke="#F1F5F9" stroke-dasharray="3 3" />

                <text x="5" y="116">25M</text>
                <line x1="38" y1="112" x2="490" y2="112" stroke="#F1F5F9" stroke-dasharray="3 3" />

                <text x="15" y="146">0</text>
                <line x1="38" y1="142" x2="490" y2="142" stroke="#E2E8F0" />
              </g>

              <!-- Area Fill -->
              <path d="M 48 64 L 132 56 L 216 44 L 300 49 L 384 32 L 468 23 L 468 142 L 48 142 Z"
                fill="url(#pnjAreaGrad)" />

              <!-- Line Stroke -->
              <path d="M 48 64 L 132 56 L 216 44 L 300 49 L 384 32 L 468 23" fill="none" stroke="#04786B"
                stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" />

              <!-- Data Points -->
              <circle cx="48" cy="64" r="4" fill="#FFFFFF" stroke="#04786B" stroke-width="2.5" />
              <circle cx="132" cy="56" r="4" fill="#FFFFFF" stroke="#04786B" stroke-width="2.5" />
              <circle cx="216" cy="44" r="4" fill="#FFFFFF" stroke="#04786B" stroke-width="2.5" />
              <circle cx="300" cy="49" r="4" fill="#FFFFFF" stroke="#04786B" stroke-width="2.5" />
              <!-- Highlighted Nov Point -->
              <circle cx="384" cy="32" r="7" fill="#04786B" fill-opacity="0.2" />
              <circle cx="384" cy="32" r="4.5" fill="#04786B" stroke="#FFFFFF" stroke-width="2" />
              <circle cx="468" cy="23" r="4" fill="#FFFFFF" stroke="#04786B" stroke-width="2.5" />

              <!-- X Axis Labels -->
              <g class="text-[11px] fill-slate-500 font-semibold" text-anchor="middle">
                <text x="48" y="162">Jul</text>
                <text x="132" y="162">Agu</text>
                <text x="216" y="162">Sep</text>
                <text x="300" y="162">Okt</text>
                <text x="384" y="162" class="fill-slate-900 font-extrabold">Nov</text>
                <text x="468" y="162">Des</text>
              </g>
            </svg>
          </div>

          <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-[10px]">
            <span class="text-slate-400">Catatan: Nilai terhitung kotor sebelum potongan PNBP Ditjen Vokasi.</span>
            <span class="font-extrabold text-[#04786B] shrink-0">Target Q4: 87.2% Terpenuhi</span>
          </div>
        </div>

        <!-- Right Chart: Proporsi Penjualan Kategori -->
        <div
          class="lg:col-span-5 bg-white rounded-2xl p-6 border border-[#F0E2D6] shadow-2xs flex flex-col justify-between space-y-4">
          <div>
            <h2 class="text-base font-extrabold text-slate-900">Proporsi Penjualan Kategori</h2>
            <p class="text-[11px] text-slate-500">Perbandingan distribusi volume pemesanan produk dan jasa</p>
          </div>

          <!-- Donut + Legend -->
          <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row items-center gap-5 py-2">
            <!-- Donut Ring -->
            <div class="relative w-32 h-32 shrink-0 flex items-center justify-center">
              <svg viewBox="0 0 36 36" class="w-32 h-32 -rotate-90">
                <circle cx="18" cy="18" r="14" fill="none" stroke="#DFC3A8" stroke-width="4.2" />
                <circle cx="18" cy="18" r="14" fill="none" stroke="#04786B" stroke-width="4.2"
                  stroke-dasharray="56.3 88" stroke-linecap="round" />
              </svg>
              <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                <span class="text-[9px] font-bold uppercase text-slate-400">Total</span>
                <span class="text-sm font-extrabold text-slate-900 leading-tight">100%</span>
                <span class="text-[9px] font-bold text-[#04786B]">126 Order</span>
              </div>
            </div>

            <!-- Category Cards -->
            <div class="flex-1 w-full space-y-2.5">
              <div class="p-3 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3]">
                <div class="flex items-center justify-between text-xs">
                  <span class="inline-flex items-center gap-1.5 font-bold text-slate-800">
                    <span class="w-2 h-2 rounded-full bg-[#04786B]"></span>
                    Inovasi Riset
                  </span>
                  <span class="font-extrabold text-[#04786B]">64%</span>
                </div>
                <div class="text-xs font-extrabold text-slate-900 mt-1 pl-3.5">Rp 308.960.000</div>
              </div>

              <div class="p-3 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3]">
                <div class="flex items-center justify-between text-xs">
                  <span class="inline-flex items-center gap-1.5 font-bold text-slate-800">
                    <span class="w-2 h-2 rounded-full bg-[#C79C73]"></span>
                    Jasa Pengujian Ruangan
                  </span>
                  <span class="font-extrabold text-[#8C5828]">36%</span>
                </div>
                <div class="text-xs font-extrabold text-slate-900 mt-1 pl-3.5">Rp 173.790.000</div>
              </div>
            </div>
          </div>

          <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2 text-[10px]">
            <span class="text-slate-400">Performa portofolio paten dan pengujian komersial</span>
            <span class="font-extrabold text-[#04786B] shrink-0">Terverifikasi SPMI</span>
          </div>
        </div>

      </div>

      <!-- RECENT TRANSACTIONS TABLE -->
      <section class="bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
          <div>
            <h2 class="text-base font-extrabold text-slate-900">Riwayat Pesanan Terbaru</h2>
            <p class="text-[11px] text-slate-500">5 transaksi komersial terakhir yang telah lunas dan terverifikasi</p>
          </div>
          <a href="{{ url('/preview-dashboard/pimpinan/transaksi') }}"
            class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#04786B] hover:underline">
            <span>Lihat Semua Transaksi</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
          </a>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="border-b border-slate-100 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                <th class="py-3.5 px-6">Tanggal</th>
                <th class="py-3.5 px-4">ID Pesanan</th>
                <th class="py-3.5 px-4">Kategori</th>
                <th class="py-3.5 px-4">Total Nominal</th>
                <th class="py-3.5 px-6 text-right">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @php
                $recentOrders = [
                  ['tgl' => '14 Nov 2025', 'id' => '#PNJ-2025-0891', 'kat' => 'Inovasi Riset', 'nom' => 'Rp 14.430.000'],
                  ['tgl' => '12 Nov 2025', 'id' => '#PNJ-2025-0887', 'kat' => 'Jasa Pengujian Ruangan', 'nom' => 'Rp 8.500.000'],
                  ['tgl' => '10 Nov 2025', 'id' => '#PNJ-2025-0884', 'kat' => 'Inovasi Riset', 'nom' => 'Rp 22.000.000'],
                  ['tgl' => '08 Nov 2025', 'id' => '#PNJ-2025-0879', 'kat' => 'Jasa Pengujian Ruangan', 'nom' => 'Rp 4.500.000'],
                  ['tgl' => '05 Nov 2025', 'id' => '#PNJ-2025-0873', 'kat' => 'Inovasi Riset', 'nom' => 'Rp 18.750.000'],
                ];
              @endphp

              @foreach ($recentOrders as $ord)
                <tr class="hover:bg-[#FCF9F6] transition">
                  <td class="py-3.5 px-6 text-slate-600 whitespace-nowrap">{{ $ord['tgl'] }}</td>
                  <td class="py-3.5 px-4 font-mono font-extrabold text-slate-900 whitespace-nowrap">{{ $ord['id'] }}</td>
                  <td class="py-3.5 px-4 whitespace-nowrap">
                    <span
                      class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">
                      <span class="w-1.5 h-1.5 rounded-full bg-[#04786B]"></span>
                      {{ $ord['kat'] }}
                    </span>
                  </td>
                  <td class="py-3.5 px-4 font-extrabold text-slate-900 whitespace-nowrap">{{ $ord['nom'] }}</td>
                  <td class="py-3.5 px-6 text-right whitespace-nowrap">
                    <span
                      class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">
                      <i data-lucide="badge-check" class="w-3.5 h-3.5"></i>
                      Lunas &amp; BAST Terbit
                    </span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div
          class="px-6 py-3.5 bg-[#FCF9F6] border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[10px] text-slate-500">
          <div class="flex items-center gap-1.5">
            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#04786B]"></i>
            <span>Rekonsiliasi berkala ditutup otomatis setiap akhir hari kerja pukul 17.00 WIB.</span>
          </div>
          <span class="font-bold text-slate-700">Menampilkan 5 dari 126 transaksi terverifikasi</span>
        </div>
      </section>

    </main>

    <!-- FOOTER -->
    <footer
      class="bg-white border-t border-[#EAD9CA] px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-400">
      <span>&copy; 2025 Politeknik Negeri Jakarta &bull; Dasbor Pimpinan PNJ Prime</span>
      <span>Tata Kelola Tarif Layanan Badan Layanan Umum</span>
    </footer>
  </div>

  <script>lucide.createIcons();</script>
</body>

</html>