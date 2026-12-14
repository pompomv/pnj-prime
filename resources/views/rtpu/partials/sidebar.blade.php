@php
  use App\Support\RolePermissions;

  $active = $active ?? 'inventaris';
  $rtpuUser = auth()->user();
  $pendingVerifCount = \App\Models\Transaksi::where('status_pembayaran', 'menunggu_pembayaran')
      ->whereNotNull('url_bukti_pembayaran')
      ->count();
  $pendingKycCount = \App\Models\User::where('role', 'eksternal')
      ->where('status_verifikasi', 'menunggu')
      ->count();
  $pendingKurasiCount = \App\Models\Inovasi::whereIn('status_kurasi', ['menunggu_validasi', 'revisi'])
      ->count();

  $canPengajuan = RolePermissions::allows($rtpuUser, 'pengajuan');
  $canKurasi    = RolePermissions::allows($rtpuUser, 'kurasi');
  $canHpp       = RolePermissions::allows($rtpuUser, 'hpp');
  $canKyc       = RolePermissions::allows($rtpuUser, 'kyc');
  $canEtalase   = RolePermissions::allows($rtpuUser, 'etalase');
  $canLaporan   = RolePermissions::allows($rtpuUser, 'laporan');

  $navItem = function (string $key, string $href, string $icon, string $label, int $badge = 0) use ($active) {
      $isActive = $active === $key;
      $cls = $isActive
          ? 'bg-[#04786B] text-white font-bold shadow-xs'
          : 'text-slate-600 hover:bg-white/80 hover:text-[#04786B]';
      $iconCls = $isActive ? '' : 'text-slate-400';
      return [$href, $icon, $label, $cls, $iconCls, $badge, $isActive];
  };

  $menus = [];
  if ($canEtalase) {
      $menus[] = $navItem('pesanan', route('rtpu.pesanan.index'), 'shopping-bag', 'Manajemen Pesanan', $pendingVerifCount);
  }
  $menus[] = $navItem('inventaris', route('dashboard'), 'package', 'Inventaris Produk');
  if ($canPengajuan) {
      $menus[] = $navItem('pengajuan', route('inovasi.create'), 'plus-circle', 'Ajukan Inovasi');
  }
  if ($canKurasi) {
      $menus[] = $navItem('kurasi', route('rtpu.kurasi.index'), 'folder-check', 'Review Usulan', $pendingKurasiCount);
  }
  if ($canHpp) {
      $menus[] = $navItem('hpp', route('harga.index'), 'badge-dollar-sign', 'Penetapan HPP & Harga');
  }
  if ($canEtalase) {
      $menus[] = $navItem('publikasi', route('rtpu.publikasi.index'), 'store', 'Publikasi Produk');
  }
  if ($canKyc) {
      $menus[] = $navItem('kyc', route('rtpu.kyc'), 'shield-check', 'Verifikasi KYC', $pendingKycCount);
  }
  if ($canLaporan) {
      $menus[] = $navItem('laporan', route('laporan.index'), 'bar-chart-3', 'Laporan & Arsip');
  }
  $menus[] = $navItem('roles', route('rtpu.roles'), 'users', 'Pengaturan Role');
@endphp

<aside class="w-64 bg-[#F9EFE6] border-r border-[#EAD9CA] flex flex-col justify-between shrink-0 sticky top-0 h-screen">
  <div class="p-5 space-y-6 overflow-y-auto">
    <a href="{{ url('/beranda') }}" class="flex items-center gap-3">
      <div class="w-9 h-9 rounded-xl bg-[#04786B] text-white font-extrabold text-sm flex items-center justify-center shadow-2xs">P</div>
      <div>
        <div class="text-sm font-extrabold text-slate-900 leading-none">PNJ Prime</div>
        <div class="text-[9px] font-bold tracking-wider uppercase text-[#04786B] mt-1">Admin RTPU</div>
      </div>
    </a>

    <div>
      <div class="px-3 mb-2 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Menu Utama</div>
      <nav class="space-y-1.5 text-xs font-semibold">
        @foreach ($menus as [$href, $icon, $label, $cls, $iconCls, $badge, $isActive])
          <a href="{{ $href }}" class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl transition {{ $cls }}">
            <span class="flex items-center gap-3 min-w-0">
              <i data-lucide="{{ $icon }}" class="w-4 h-4 shrink-0 {{ $iconCls }}"></i>
              <span class="truncate">{{ $label }}</span>
            </span>
            @if ($badge > 0)
              <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $isActive ? 'bg-white text-[#04786B]' : 'bg-amber-100 text-amber-800' }}">
                {{ $badge }}
              </span>
            @endif
          </a>
        @endforeach
      </nav>
    </div>
  </div>

  <div class="p-4 space-y-2.5">
    <a href="{{ route('home') }}"
       class="flex items-center justify-center gap-2 w-full py-2.5 px-3 rounded-xl bg-white hover:bg-[#E6F4F1] border border-[#EAD9CA] hover:border-[#04786B]/40 text-xs font-bold text-slate-700 hover:text-[#04786B] transition">
      <i data-lucide="home" class="w-3.5 h-3.5 text-[#04786B]"></i>
      <span>Kembali ke Beranda</span>
    </a>

    <div class="p-3 rounded-2xl bg-white border border-[#EAD9CA] flex items-center justify-between gap-2 shadow-2xs">
      <div class="flex items-center gap-2.5 min-w-0">
        <div class="w-8 h-8 rounded-full bg-[#04786B] text-white flex items-center justify-center shrink-0">
          <i data-lucide="user" class="w-4 h-4"></i>
        </div>
        <div class="min-w-0">
          <div class="text-xs font-extrabold text-slate-900 truncate">{{ $rtpuUser->name ?? 'Staf RTPU' }}</div>
          <div class="text-[10px] text-[#04786B] font-semibold">Sentra Bisnis PNJ</div>
        </div>
      </div>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="text-slate-400 hover:text-rose-600 shrink-0" title="Keluar">
          <i data-lucide="log-out" class="w-4 h-4"></i>
        </button>
      </form>
    </div>
  </div>
</aside>
