<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Produk dari Hasil Kurasi Riset - PNJ Prime</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBF0E6; color: #1E293B; }</style>
</head>
<body class="min-h-screen flex bg-[#FBF0E6] text-slate-800 antialiased">
  <aside class="w-64 bg-[#F9EFE6] border-r border-[#EAD9CA] flex flex-col justify-between shrink-0 sticky top-0 h-screen">
    <div class="p-5 space-y-6">
      <a href="{{ url('/beranda') }}" class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-[#04786B] text-white font-extrabold text-sm flex items-center justify-center">P</div>
        <div><div class="text-sm font-extrabold text-slate-900 leading-none">PNJ Prime</div><div class="text-[9px] font-bold uppercase text-[#04786B] mt-1">Admin RTPU</div></div>
      </a>
      <nav class="space-y-1.5 text-xs font-semibold">
        <a href="{{ url('/preview-dashboard/pimpinan/transaksi') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="shopping-bag" class="w-4 h-4 text-slate-400"></i><span>Manajemen Pesanan</span></a>
        <a href="{{ url('/preview-dashboard/rtpu') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl bg-[#04786B] text-white font-bold shadow-xs"><i data-lucide="package" class="w-4 h-4"></i><span>Inventaris Produk</span></a>
        <a href="{{ url('/preview-dashboard/rtpu/publikasi') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="store" class="w-4 h-4 text-slate-400"></i><span>Publikasi Produk</span></a>
        <a href="{{ url('/preview-dashboard/rtpu/kyc') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="shield-check" class="w-4 h-4 text-slate-400"></i><span>Verifikasi KYC</span></a>
        <a href="{{ url('/preview-dashboard/pimpinan') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="bar-chart-3" class="w-4 h-4 text-slate-400"></i><span>Laporan &amp; Arsip</span></a>
      </nav>
    </div>
    <div class="p-4"><div class="p-3 rounded-2xl bg-white border border-[#EAD9CA] text-xs font-extrabold text-slate-900">Staf RTPU &bull; <span class="text-[#04786B]">Sentra Bisnis PNJ</span></div></div>
  </aside>
  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-[#FBF0E6]/95 border-b border-[#EAD9CA] px-8 flex items-center justify-between sticky top-0 z-30">
      <div class="text-xs text-slate-500">Sentra Bisnis &amp; Inovasi &gt; <a href="{{ url('/preview-dashboard/rtpu') }}" class="text-[#04786B] font-bold">Inventaris Produk</a></div>
      <a href="{{ url('/preview-dashboard/rtpu') }}" class="px-3.5 py-1.5 rounded-xl bg-white border border-[#EAD9CA] text-xs font-bold text-[#04786B]">&larr; Kembali ke Inventaris</a>
    </header>
    <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">
      <div class="bg-white rounded-3xl p-6 border border-[#F0E2D6] flex flex-wrap items-center justify-between gap-4">
        <div>
          <div class="text-[10px] font-extrabold uppercase text-[#04786B]">Penetapan Portofolio Hasil Riset</div>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Tambah Produk dari Hasil Kurasi Riset</h1>
          <p class="text-xs text-slate-600 mt-1">Pilih invensi terapan yang telah diverifikasi dan disetujui tarif resminya oleh Pimpinan untuk didaftarkan ke inventaris PNJ Prime.</p>
        </div>
        <div class="flex gap-3">
          <div class="px-4 py-3 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3] text-center"><div class="text-[9px] font-extrabold uppercase text-slate-400">Siap Diterbitkan</div><div class="text-lg font-extrabold">12 Invensi</div></div>
          <div class="px-4 py-3 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3] text-center"><div class="text-[9px] font-extrabold uppercase text-slate-400">SK Tarif BLU</div><div class="text-lg font-extrabold text-[#04786B]">100% Legal</div></div>
        </div>
      </div>
      <div class="space-y-4">
        @foreach ([
          ['id'=>'#PNJ-INV-2025-042','sk'=>'SK: 1044/BLU/RTPU/X/2025','tgl'=>'28 Okt 2025','trl'=>'TRL 7','judul'=>'PNJ VibroGuard AI - Sensor Monitoring Mesin Presisi','lab'=>'Lab. Manufaktur Cerdas & Teknik Mesin • Dr. Aris Sudarsono','hpp'=>'Rp 8.500.000','margin'=>'+14.0% Margin','tarif'=>'Rp 9.690.000'],
          ['id'=>'#PNJ-INV-2025-011','sk'=>'SK: 0982/BLU/RTPU/X/2025','tgl'=>'25 Okt 2025','trl'=>'TRL 8','judul'=>'Smart Aerator IoT Tambak Udang Otomatis','lab'=>'Lab. Instrumentasi Kelautan • Ir. Handoko Wibisono, M.T.','hpp'=>'Rp 3.800.000','margin'=>'+36.8% Margin','tarif'=>'Rp 5.200.000'],
          ['id'=>'#PNJ-INV-2025-023','sk'=>'SK: 0915/BLU/RTPU/X/2025','tgl'=>'20 Okt 2025','trl'=>'TRL 7','judul'=>'Kit Deteksi Cepat Residu Pestisida Hortikultura','lab'=>'Lab. Kimia Analitik • Dra. Ratna Kusumastuti, M.Si.','hpp'=>'Rp 850.000','margin'=>'+47.1% Margin','tarif'=>'Rp 1.250.000'],
          ['id'=>'#PNJ-INV-2025-018','sk'=>'SK: 0871/BLU/RTPU/X/2025','tgl'=>'18 Okt 2025','trl'=>'TRL 9','judul'=>'Mesin Pengering Gabah Otomatis Hybrid Surya','lab'=>'Lab. Konversi Energi • Dr. Eng. Budi Santoso','hpp'=>'Rp 12.500.000','margin'=>'+34.4% Margin','tarif'=>'Rp 16.800.000'],
        ] as $item)
        <div class="bg-white rounded-3xl p-5 border border-[#F0E2D6] flex flex-col md:flex-row gap-5 items-center">
          <div class="relative w-full md:w-52 h-40 rounded-2xl overflow-hidden bg-slate-800 shrink-0">
            <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=600&q=80" class="w-full h-full object-cover opacity-85" />
            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-lg bg-[#04786B] text-white text-[10px] font-extrabold">{{ $item['trl'] }}</span>
          </div>
          <div class="flex-1 space-y-3">
            <div class="flex justify-between text-[10px]"><span class="font-mono font-extrabold text-[#04786B]">{{ $item['id'] }} &bull; <span class="text-slate-400">{{ $item['sk'] }}</span></span><span class="text-[#04786B] font-bold">✓ Disetujui: {{ $item['tgl'] }}</span></div>
            <h2 class="text-lg font-extrabold text-slate-900">{{ $item['judul'] }}</h2>
            <p class="text-[11px] text-slate-500">{{ $item['lab'] }}</p>
            <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
              <div class="flex gap-6">
                <div><div class="text-[9px] uppercase font-bold text-slate-400">HPP Dasar Riset</div><div class="text-sm font-extrabold">{{ $item['hpp'] }}</div></div>
                <div><div class="text-[9px] uppercase font-bold text-[#04786B]">Tarif Resmi BLU ({{ $item['margin'] }})</div><div class="text-lg font-extrabold text-[#04786B]">{{ $item['tarif'] }}</div></div>
              </div>
              <a href="{{ url('/preview-dashboard/rtpu/publikasi') }}" class="px-4 py-2 rounded-xl bg-[#04786B] text-white text-xs font-extrabold">Pilih &amp; Terbitkan ke Inventaris &rarr;</a>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </main>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>
