<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Verifikasi KYC Eksternal - Admin RTPU PNJ Prime</title>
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
        <a href="{{ url('/preview-dashboard/rtpu/publikasi') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="store" class="w-4 h-4 text-slate-400"></i><span>Publikasi Produk</span></a>
        <a href="{{ url('/preview-dashboard/rtpu/kyc') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl bg-[#04786B] text-white font-bold shadow-xs"><i data-lucide="shield-check" class="w-4 h-4"></i><span>Verifikasi KYC</span></a>
        <a href="{{ url('/preview-dashboard/pimpinan') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-slate-600 hover:bg-white/80"><i data-lucide="bar-chart-3" class="w-4 h-4 text-slate-400"></i><span>Laporan &amp; Arsip</span></a>
      </nav>
    </div>
    <div class="p-4"><div class="p-3 rounded-2xl bg-white border border-[#EAD9CA] text-xs font-extrabold">Staf RTPU &bull; Sentra Bisnis PNJ</div></div>
  </aside>
  <div class="flex-1 flex flex-col min-w-0 pb-24">
    <header class="h-16 bg-[#FBF0E6]/95 border-b border-[#EAD9CA] px-8 flex items-center justify-between sticky top-0 z-30">
      <div class="text-xs text-slate-500">Riset &amp; Tata Kelola / <span class="font-bold text-[#04786B]">Verifikasi KYC</span></div>
      <div class="px-3.5 py-1.5 rounded-xl bg-white border border-[#EAD9CA] text-xs font-bold text-[#04786B]">Pendaftar 3 dari 8</div>
    </header>
    <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">
      <div>
        <span class="px-2.5 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">● ANTREAN VERIFIKASI KYC</span>
        <h1 class="text-2xl font-extrabold text-slate-900 mt-1.5">Verifikasi Dokumen Pendaftaran Eksternal</h1>
        <p class="text-xs text-slate-600">Periksa keabsahan identitas KTP dan NPWP pendaftar baru sebelum memberikan akses penuh ke layanan transaksi PNJ Prime.</p>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-6 space-y-4 text-xs">
          <div class="bg-white rounded-3xl p-5 border border-[#F0E2D6] space-y-3">
            <div class="flex justify-between items-center">
              <div><div class="text-sm font-extrabold">Budi Santoso, S.T. ✓</div><div class="text-[11px] text-slate-500">Mitra Industri / Perusahaan</div></div>
              <span class="px-2.5 py-1 rounded-lg bg-[#FCF6F0] font-mono text-[10px] font-extrabold text-[#04786B]">ID: #REG-2025-8841</span>
            </div>
            <div class="p-3 rounded-xl bg-[#FCF6F0]">Nama KTP: <strong>Budi Santoso</strong></div>
            <div class="p-3 rounded-xl bg-[#FCF6F0] font-mono">NIK: <strong class="text-[#04786B]">3171052804890003</strong></div>
            <div class="p-3 rounded-xl bg-[#FCF6F0] font-mono">NPWP: <strong class="text-[#04786B]">09.123.456.7-888.000</strong></div>
            <div class="p-3 rounded-xl bg-[#FCF6F0]">Institusi: <strong>PT Rekayasa Dinamika Industri</strong></div>
            <div class="p-3 rounded-xl bg-[#FCF6F0]">Alamat: <strong>Jl. Jend. Sudirman Kav. 50, Jakarta Selatan 12910</strong></div>
          </div>
        </div>
        <div class="lg:col-span-6 bg-white rounded-3xl p-5 border border-[#F0E2D6] space-y-4">
          <div class="flex gap-2 text-xs">
            <button type="button" onclick="document.getElementById('kycTitle').textContent='PRATINJAU DOKUMEN KTP — BUDI SANTOSO (3171052804890003)'" class="px-3.5 py-2 rounded-xl bg-[#FCF6F0] border border-[#04786B] text-[#04786B] font-extrabold">Foto KTP (Kartu Tanda Penduduk)</button>
            <button type="button" onclick="document.getElementById('kycTitle').textContent='PRATINJAU DOKUMEN NPWP — PT REKAYASA DINAMIKA INDUSTRI (09.123.456.7-888.000)'" class="px-3.5 py-2 rounded-xl bg-slate-50 text-slate-600 font-semibold">Foto NPWP (Pajak)</button>
          </div>
          <div class="h-64 rounded-2xl bg-[#EFE6DC] border border-[#E2D2C3] flex flex-col items-center justify-center p-6 text-center">
            <div id="kycTitle" class="text-sm font-extrabold text-slate-700">PRATINJAU DOKUMEN KTP — BUDI SANTOSO (3171052804890003)</div>
            <div class="text-xs font-extrabold tracking-widest uppercase text-slate-400 mt-2">TERVERIFIKASI PNJ PRIME &bull; HAK PRIVASI DILINDUNGI</div>
          </div>
        </div>
      </div>
    </main>
    <div class="fixed bottom-4 inset-x-4 lg:left-68 max-w-5xl mx-auto bg-white rounded-2xl p-4 border border-[#E7D4C5] shadow-lg flex flex-wrap items-center justify-between gap-4 z-40">
      <div class="text-xs font-bold text-[#04786B]">Keputusan Verifikasi &bull; Siap Diproses</div>
      <div class="flex gap-2 text-xs">
        <button type="button" onclick="alert('Permintaan unggah ulang dikirim.')" class="px-3.5 py-2 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] font-bold">↺ Minta Unggah Ulang</button>
        <button type="button" onclick="alert('Pendaftaran ditolak.')" class="px-3.5 py-2 rounded-xl bg-white border border-rose-200 font-bold text-rose-600">✕ Tolak Pendaftaran</button>
        <button type="button" onclick="alert('Akun Mitra Industri PT Rekayasa Dinamika Industri berhasil disetujui!')" class="px-4 py-2 rounded-xl bg-[#04786B] text-white font-extrabold">✓ Setujui Akun</button>
      </div>
    </div>
  </div>
  <script>lucide.createIcons();</script>
</body>
</html>
