<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Publikasi Produk Riset ke Etalase Publik - PNJ Prime</title>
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
        <a href="{{ url('/preview-dashboard/rtpu') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="package" class="w-4 h-4 text-slate-400"></i><span>Inventaris Produk</span></a>
        <a href="{{ url('/preview-dashboard/rtpu/publikasi') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl bg-[#04786B] text-white font-bold shadow-xs"><i data-lucide="store" class="w-4 h-4"></i><span>Publikasi Produk</span></a>
        <a href="{{ url('/preview-dashboard/rtpu/kyc') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="shield-check" class="w-4 h-4 text-slate-400"></i><span>Verifikasi KYC</span></a>
        <a href="{{ url('/preview-dashboard/pimpinan') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="bar-chart-3" class="w-4 h-4 text-slate-400"></i><span>Laporan &amp; Arsip</span></a>
      </nav>
    </div>
    <div class="p-4"><div class="p-3 rounded-2xl bg-white border border-[#EAD9CA] text-xs font-extrabold">Staf RTPU &bull; Sentra Bisnis PNJ</div></div>
  </aside>
  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-[#FBF0E6]/95 border-b border-[#EAD9CA] px-8 flex items-center justify-between sticky top-0 z-30">
      <div class="text-xs text-slate-500">Riset &amp; Tata Kelola / <span class="font-bold text-slate-900">Sentra Publikasi Produk</span></div>
      <a href="{{ url('/preview-dashboard/rtpu') }}" class="px-4 py-2 rounded-xl bg-[#F5E9DD] border border-[#E7D4C5] text-xs font-extrabold">&larr; Kembali ke Daftar</a>
    </header>
    <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">
      <div>
        <span class="px-3 py-1 rounded-full bg-[#04786B] text-white text-[11px] font-bold">✓ Disetujui Pimpinan (Siap Publikasi)</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Publikasi Produk Riset ke Etalase Publik</h1>
        <p class="text-xs text-slate-600 mt-1">Lengkapi rincian komersial produk riset yang telah diverifikasi dan disetujui harga oleh Pimpinan sebelum ditayangkan di katalog publik PNJ Prime.</p>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 space-y-6">
          <div class="bg-white rounded-3xl p-6 border border-[#F0E2D6] space-y-3">
            <div class="flex justify-between"><span class="text-sm font-extrabold">Dasar Inovasi Terpilih</span><span class="px-2.5 py-0.5 rounded bg-[#04786B] text-white text-[10px] font-extrabold">TRL 7</span></div>
            <div class="flex flex-wrap justify-between items-center gap-3">
              <div><div class="text-xs font-extrabold">Sistem IoT Monitoring Getaran Mesin Presisi</div><div class="text-[11px] text-slate-500">Lab. Manufaktur Cerdas &amp; Teknik Mesin (Dr. Aris Sudarsono)</div></div>
              <div class="px-4 py-2 rounded-xl bg-[#FCF6F0] border border-[#EFE0D3] text-xs">Harga Dasar Disetujui: <strong class="text-[#04786B]">Rp 8.500.000</strong></div>
            </div>
          </div>
          <div class="bg-white rounded-3xl p-6 border border-[#F0E2D6] space-y-4">
            <div class="text-sm font-extrabold">Kelengkapan Deskripsi Promosi</div>
            <div><label class="block text-xs font-extrabold mb-1">Judul Promosi / Nama Komersial di Etalase</label><input type="text" value="PNJ VibroGuard AI - Sensor Monitoring Mesin Industri" class="w-full px-4 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs font-semibold" /></div>
            <div><label class="block text-xs font-extrabold mb-1">Deskripsi Ringkas &amp; Manfaat</label><textarea rows="3" class="w-full px-4 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs">PNJ VibroGuard AI adalah perangkat inspeksi getaran mesin industri real-time rancangan Lab Manufaktur Cerdas PNJ. Mendeteksi anomali bearing dan poros sebelum terjadi kerusakan fatal dengan akurasi 94%.</textarea></div>
            <div class="grid grid-cols-2 gap-4">
              <div><label class="block text-xs font-extrabold mb-1">Ketersediaan Unit</label><input type="text" value="Ready Stock (5 Unit)" class="w-full px-3.5 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs font-bold" /></div>
              <div><label class="block text-xs font-extrabold mb-1">Estimasi Pengiriman</label><input type="text" value="2 - 3 Hari Kerja" class="w-full px-3.5 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs font-bold" /></div>
            </div>
          </div>
        </div>
        <div class="lg:col-span-4 space-y-5">
          <div class="bg-white rounded-3xl p-6 border border-[#F0E2D6] space-y-3 text-xs">
            <div class="text-sm font-extrabold">Perhitungan Harga Jual</div>
            <div class="flex justify-between"><span class="text-slate-500">Harga Dasar Riset</span><strong>Rp 8.500.000</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">PPN (11%)</span><strong>Rp 935.000</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Biaya Layanan BLU (3%)</span><strong>Rp 255.000</strong></div>
            <div class="p-4 rounded-2xl bg-[#FCF6F0] border border-[#EFE0D3] flex items-center justify-between">
              <div><div class="text-[9px] font-extrabold uppercase text-slate-500">Total Harga Jual Etalase</div><div class="text-xl font-extrabold text-[#04786B]">Rp 9.690.000</div></div>
              <span class="px-2.5 py-1 rounded-lg bg-[#04786B] text-white text-[10px] font-extrabold">Katalog Resmi</span>
            </div>
          </div>
          <div class="bg-white rounded-3xl p-5 border border-[#F0E2D6] space-y-2.5">
            <button type="button" onclick="alert('Produk PNJ VibroGuard AI berhasil dipublikasikan ke Marketplace Publik PNJ Prime!')" class="w-full py-3 rounded-xl bg-[#04786B] text-white text-xs font-extrabold">🚀 Publikasikan ke Marketplace Publik</button>
            <button type="button" onclick="alert('Disimpan sebagai draf.')" class="w-full py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] text-xs font-bold">Simpan Sebagai Draf</button>
          </div>
        </div>
      </div>
    </main>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>
