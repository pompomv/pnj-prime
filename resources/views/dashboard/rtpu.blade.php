<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manajemen Inventaris Produk - Admin RTPU PNJ Prime</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBF0E6; color: #1E293B; }</style>
</head>
<body class="min-h-screen flex bg-[#FBF0E6] text-slate-800 antialiased">
  @include(auth()->check() && auth()->user()->isP3m() ? 'p3m.partials.sidebar' : 'rtpu.partials.sidebar', ['active' => 'inventaris'])
  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-[#FBF0E6]/95 backdrop-blur border-b border-[#EAD9CA] px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
      <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium"><span>Sentra Bisnis &amp; Inovasi</span><span>&gt;</span><span class="text-[#04786B] font-bold">Inventaris Produk</span></nav>
      <div class="flex items-center gap-3">
        <input type="text" onkeyup="filterInventaris(this.value)" placeholder="Cari data, kode batch..." class="hidden sm:block w-56 px-3.5 py-1.5 rounded-xl bg-white border border-[#EAD9CA] text-xs" />
        <div class="w-9 h-9 rounded-full bg-[#04786B] text-white flex items-center justify-center"><i data-lucide="user" class="w-4 h-4"></i></div>
      </div>
    </header>
    <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
          <div class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-[#04786B]"><span class="w-2 h-2 rounded-full bg-[#04786B]"></span>Sentra Inovasi Vokasi PNJ</div>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Manajemen Inventaris Produk</h1>
          <p class="text-xs text-slate-600 mt-1">Kelola ketersediaan stok, kategori, dan visibilitas inovasi riset komersial PNJ.</p>
        </div>
        <a href="{{ url('/preview-dashboard/rtpu/tambah-produk') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold shadow-xs transition shrink-0"><i data-lucide="plus-circle" class="w-4 h-4"></i><span>+ Tambah Produk Baru</span></a>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs"><div class="text-[10px] font-extrabold uppercase text-slate-400">Total Produk</div><div class="text-3xl font-extrabold text-slate-900 mt-2">42 <span class="text-xs font-semibold text-slate-500">Produk</span></div><p class="text-[10px] text-slate-400 mt-1">Terdaftar di 5 laboratorium riset</p></div>
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs"><div class="text-[10px] font-extrabold uppercase text-slate-400">Stok Tersedia</div><div class="text-3xl font-extrabold text-[#04786B] mt-2">34 <span class="text-xs font-semibold text-slate-500">Produk</span></div><p class="text-[10px] text-[#04786B] font-semibold mt-1">Siap distribusikan ke mitra</p></div>
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs"><div class="text-[10px] font-extrabold uppercase text-slate-400">Stok Kritis</div><div class="text-3xl font-extrabold text-slate-900 mt-2">5 <span class="text-xs font-semibold text-slate-500">Produk</span></div><p class="text-[10px] text-slate-500 mt-1">Perlu penjadwalan fabrikasi ulang</p></div>
        <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs"><div class="text-[10px] font-extrabold uppercase text-slate-400">Non-Aktif / Draft</div><div class="text-3xl font-extrabold text-slate-900 mt-2">3 <span class="text-xs font-semibold text-slate-500">Produk</span></div><p class="text-[10px] text-slate-400 mt-1">Disembunyikan dari katalog publik</p></div>
      </div>
      <section class="bg-white rounded-3xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-[#FCF3EB] border-b border-[#EFE0D3] text-[10px] font-extrabold uppercase text-[#04786B]">
                <th class="py-3.5 px-6">Nama Produk &amp; SKU</th><th class="py-3.5 px-4">Kategori</th><th class="py-3.5 px-4">Status Stok</th><th class="py-3.5 px-4">Harga Patokan</th><th class="py-3.5 px-6 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @foreach ([
                ['nama'=>'PNJ VibroGuard AI','sku'=>'PNJ-INV-001','lab'=>'Lab Manufaktur Cerdas','kat'=>'IoT & Otomasi','stok'=>'Tersedia (18 Unit)','cls'=>'bg-[#E6F4F1] text-[#04786B]','harga'=>'Rp 9.690.000'],
                ['nama'=>'Modul Inverter Surya 5kW','sku'=>'PNJ-INV-002','lab'=>'Lab Konversi Energi','kat'=>'Energi Terbarukan','stok'=>'Tersedia (5 Unit)','cls'=>'bg-[#E6F4F1] text-[#04786B]','harga'=>'Rp 18.200.000'],
                ['nama'=>'Smart Water Quality Sensor','sku'=>'PNJ-INV-003','lab'=>'Lab Instrumentasi Lingkungan','kat'=>'IoT & Otomasi','stok'=>'Menipis (2 Unit)','cls'=>'bg-amber-50 text-amber-800','harga'=>'Rp 4.500.000'],
                ['nama'=>'Mesin CNC Router Desktop 3-Axis','sku'=>'PNJ-INV-004','lab'=>'Lab Mekatronika Vokasi','kat'=>'Peralatan Pabrik','stok'=>'Habis (0 Unit)','cls'=>'bg-rose-50 text-rose-700','harga'=>'Rp 32.000.000'],
                ['nama'=>'Bioplastik Selulosa Limbah Sawit','sku'=>'PNJ-INV-005','lab'=>'Lab Bioproses Terapan','kat'=>'Material Hijau','stok'=>'Disembunyikan (Draft)','cls'=>'bg-slate-100 text-slate-600','harga'=>'Rp 850.000'],
              ] as $p)
              <tr class="inv-row hover:bg-[#FCF9F6]">
                <td class="py-4 px-6"><div class="font-extrabold text-slate-900">{{ $p['nama'] }}</div><div class="text-[10px] text-[#04786B] font-mono">{{ $p['sku'] }} &bull; <span class="text-slate-500 font-sans">{{ $p['lab'] }}</span></div></td>
                <td class="py-4 px-4"><span class="px-3 py-1 rounded-xl bg-[#FCF3EB] font-bold">{{ $p['kat'] }}</span></td>
                <td class="py-4 px-4"><span class="px-3 py-1 rounded-full {{ $p['cls'] }} text-[10px] font-extrabold">{{ $p['stok'] }}</span></td>
                <td class="py-4 px-4 font-extrabold text-slate-900">{{ $p['harga'] }}</td>
                <td class="py-4 px-6 text-right"><a href="{{ url('/preview-dashboard/rtpu/publikasi') }}" class="px-3 py-1.5 rounded-xl bg-[#FCF3EB] text-[#04786B] font-bold">Publikasi</a></td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </section>
    </main>
  </div>
  <script>lucide.createIcons(); function filterInventaris(q){ document.querySelectorAll('.inv-row').forEach(r => r.style.display = r.textContent.toLowerCase().includes(q.toLowerCase()) ? '' : 'none'); }</script>
</body>
</html>
