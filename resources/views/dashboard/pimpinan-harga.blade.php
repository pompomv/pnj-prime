<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kurasi & Penetapan Harga Inovasi - Dasbor Pimpinan PNJ Prime</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBF0E6; color: #1E293B; }</style>
</head>
<body class="min-h-screen flex bg-[#FBF0E6] text-slate-800 antialiased">
  @if (auth()->check() && auth()->user()->isP3m())
    @include('p3m.partials.sidebar', ['active' => 'hpp'])
  @elseif (auth()->check() && auth()->user()->isRtpu())
    @include('rtpu.partials.sidebar', ['active' => 'inventaris'])
  @else
    <aside class="w-64 bg-[#F9EFE6] border-r border-[#EAD9CA] flex flex-col justify-between shrink-0 sticky top-0 h-screen">
      <div class="p-5 space-y-6">
        <a href="{{ url('/beranda') }}" class="flex items-center gap-3">
          <div class="w-9 h-9 rounded-xl bg-[#04786B] text-white font-extrabold text-sm flex items-center justify-center">P</div>
          <div><div class="text-sm font-extrabold text-slate-900 leading-none">PNJ Prime</div><div class="text-[10px] text-slate-500 mt-1">Dasbor Pimpinan</div></div>
        </a>
        <nav class="space-y-1.5 text-xs font-semibold">
          <a href="{{ route('harga.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl bg-[#04786B] text-white font-bold shadow-xs"><i data-lucide="badge-dollar-sign" class="w-4 h-4"></i><span>Kurasi &amp; Harga Inovasi</span></a>
          <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="bar-chart-2" class="w-4 h-4 text-slate-400"></i><span>Laporan &amp; Analitik</span></a>
        </nav>
      </div>
      <div class="p-4"><div class="p-3 rounded-2xl bg-white border border-[#EAD9CA] text-xs font-extrabold">{{ auth()->user()?->name ?? 'Pimpinan PNJ' }}</div></div>
    </aside>
  @endif
  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-[#FBF0E6]/95 border-b border-[#EAD9CA] px-8 flex items-center justify-between sticky top-0 z-30">
      <div class="text-xs font-extrabold text-slate-800">Kurasi &amp; Penetapan Harga Inovasi</div>
      <span class="text-xs font-bold text-[#04786B]">● 4 Usulan Memerlukan Tindakan</span>
    </header>
    <main class="p-6 lg:p-8 max-w-5xl w-full mx-auto space-y-6">
      <div><h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Penetapan Portofolio Inovasi</h1><p class="text-xs text-slate-600 mt-1">Verifikasi kesiapan teknologi dan tentukan harga komersial produk inovasi.</p></div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6]"><div class="text-[11px] text-slate-500">Perlu Ditetapkan Harga</div><div class="text-2xl font-extrabold mt-1">4 Inovasi</div></div>
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6]"><div class="text-[11px] text-slate-500">Telah Rilis Komersial</div><div class="text-2xl font-extrabold mt-1">18 Produk</div></div>
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6]"><div class="text-[11px] text-slate-500">Rata-rata Margin</div><div class="text-2xl font-extrabold mt-1">24.5%</div></div>
      </div>
      <div class="bg-white rounded-3xl p-6 sm:p-7 border border-[#E7D4C5] space-y-5">
        <div class="flex justify-between items-start">
          <div>
            <span class="px-2.5 py-0.5 rounded bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">#PNJ-INV-2025-042 &bull; TRL 7</span>
            <h2 class="text-lg font-extrabold text-slate-900 mt-1.5">Sistem IoT Monitoring Getaran Mesin Presisi Berbasis AI</h2>
            <p class="text-[11px] text-slate-500">Pengusul: Lab. Manufaktur Cerdas &amp; Teknik Mesin (Dr. Aris Sudarsono)</p>
          </div>
          <span class="px-3 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">Sedang Ditelaah</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
          <div><label class="block font-extrabold mb-1">Estimasi HPP (Rp)</label><input id="hppInput" type="number" value="4850000" oninput="hitungMargin()" class="w-full px-4 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] font-extrabold" /></div>
          <div><label class="block font-extrabold mb-1">Rekomendasi Harga Jual (Rp)</label><input id="jualInput" type="number" value="8500000" oninput="hitungMargin()" class="w-full px-4 py-2.5 rounded-xl bg-[#E6F4F1]/60 border border-[#04786B] font-extrabold" /><div id="marginText" class="text-[10px] font-bold text-[#04786B] mt-1">Margin estimasi: ~75.3%</div></div>
        </div>
        <div class="flex justify-end gap-2.5 text-xs">
          <button type="button" onclick="alert('Permintaan revisi dikirim.')" class="px-4 py-2.5 rounded-xl bg-white border border-[#E7D4C5] font-bold">Minta Revisi</button>
          <button type="button" onclick="alert('Harga jual resmi ditetapkan!')" class="px-5 py-2.5 rounded-xl bg-[#04786B] text-white font-extrabold">✓ Setujui &amp; Tetapkan Harga</button>
        </div>
      </div>
    </main>
  </div>
  <script>lucide.createIcons(); function hitungMargin(){ const h=Number(document.getElementById('hppInput').value)||1; const j=Number(document.getElementById('jualInput').value)||0; document.getElementById('marginText').textContent='Margin estimasi: ~'+(((j-h)/h)*100).toFixed(1)+'%'; }</script>
</body>
</html>
