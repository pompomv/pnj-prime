<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'PNJ Prime - E-Commerce & Layanan Riset Terapan PNJ')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #FBF0E6;
      background-image:
        radial-gradient(at 0% 0%, rgba(4, 120, 107, 0.07) 0px, transparent 48%),
        radial-gradient(at 100% 10%, rgba(217, 119, 6, 0.06) 0px, transparent 42%);
      background-attachment: fixed;
      color: #1E293B;
    }

    /* Micro-interactions & tactile polish */
    main section, main .bg-white.rounded-2xl, main .bg-white.rounded-3xl {
      transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.25s ease;
    }
    main a[class*="bg-[#04786B]"], main button[class*="bg-[#04786B]"] {
      transition: transform 0.18s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease, background-color 0.2s ease;
    }
    main a[class*="bg-[#04786B]"]:hover, main button[class*="bg-[#04786B]"]:hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 20px -4px rgba(4, 120, 107, 0.32);
    }
    main a[class*="bg-[#04786B]"]:active, main button[class*="bg-[#04786B]"]:active {
      transform: translateY(0) scale(0.985);
    }

    /* Smooth scroll reveal */
    .pnj-reveal {
      opacity: 0;
      transform: translateY(14px);
      transition: opacity 0.55s cubic-bezier(0.16, 1, 0.3, 1), transform 0.55s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .pnj-reveal.is-visible {
      opacity: 1;
      transform: translateY(0);
    }
    @media (prefers-reduced-motion: reduce) {
      .pnj-reveal { opacity: 1; transform: none; transition: none; }
    }
  </style>
  @stack('styles')
</head>
<body class="min-h-screen flex flex-col justify-between bg-[#FBF0E6] text-slate-800 antialiased">

  <!-- TOP GLOBAL NAVBAR -->
  <header class="sticky top-0 z-50 bg-white/88 backdrop-blur-lg border-b border-[#EAD9CA]/80 shadow-[0_4px_24px_rgba(15,23,42,0.035)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between gap-4">

      <!-- 1. Brand Logo Kiri -->
      <a href="{{ url('/beranda') }}" class="group flex items-center gap-3 shrink-0">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#04786B] to-[#035C52] text-white font-extrabold text-sm flex items-center justify-center shadow-sm shadow-[#04786B]/25 group-hover:scale-[1.04] transition-transform duration-200">
          PNJ
        </div>
        <div class="leading-tight">
          <div class="text-[15px] font-extrabold tracking-tight text-slate-900">
            PNJ <span class="text-[#04786B]">PRIME</span>
          </div>
          <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">
            UPA-RTPU Politeknik Negeri Jakarta
          </div>
        </div>
      </a>

      <!-- 2. Navigasi Utama Terpusat (Floating Pill Nav) -->
      @php
        $isBeranda = request()->is('beranda') || request()->is('/');
        $isLab     = (request()->is('katalog*') && request('kategori') === 'lab') || request()->is('layanan-lab*');
        $isKatalog = ((request()->is('katalog*') && request('kategori') !== 'lab') || request()->is('katalog-inovasi*'));
        $isTentang = request()->is('tentang-kami*');
      @endphp
      <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-1 p-1 rounded-full bg-[#FAF4EE]/95 border border-[#EAD9CA]/90 shadow-inner">
        <a href="{{ url('/beranda') }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold transition-all duration-200 {{ $isBeranda ? 'bg-white text-[#04786B] shadow-xs ring-1 ring-[#E7D4C5]/70' : 'text-slate-600 hover:text-[#04786B] hover:bg-white/60' }}">
          Beranda
        </a>
        <a href="{{ url('/katalog') }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold transition-all duration-200 {{ $isKatalog ? 'bg-white text-[#04786B] shadow-xs ring-1 ring-[#E7D4C5]/70' : 'text-slate-600 hover:text-[#04786B] hover:bg-white/60' }}">
          Katalog Produk
        </a>
        <a href="{{ url('/katalog?kategori=lab') }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold transition-all duration-200 {{ $isLab ? 'bg-white text-[#04786B] shadow-xs ring-1 ring-[#E7D4C5]/70' : 'text-slate-600 hover:text-[#04786B] hover:bg-white/60' }}">
          Layanan Lab
        </a>
        <a href="{{ url('/tentang-kami') }}"
           class="px-4 py-1.5 rounded-full text-xs font-bold transition-all duration-200 {{ $isTentang ? 'bg-white text-[#04786B] shadow-xs ring-1 ring-[#E7D4C5]/70' : 'text-slate-600 hover:text-[#04786B] hover:bg-white/60' }}">
          Tentang Kami
        </a>
      </nav>

      <!-- 3. Aksi & Profil Kanan -->
      <div class="flex items-center gap-2.5 shrink-0">

        <!-- Dropdown Pintasan Halaman -->
        <div class="relative">
          <button type="button" id="pageSwitcherBtn"
                  onclick="document.getElementById('pageSwitcherMenu').classList.toggle('hidden')"
                  class="w-9 h-9 rounded-full bg-[#FAF4EE] hover:bg-[#F2E4D7] border border-[#E7D4C5] text-[#04786B] flex items-center justify-center transition-all duration-200 hover:border-[#04786B]/40"
                  title="Pintasan Halaman" aria-label="Pintasan Halaman">
            <i data-lucide="layout-grid" class="w-4 h-4"></i>
          </button>

          <div id="pageSwitcherMenu"
               class="hidden absolute right-0 mt-2.5 w-60 bg-white rounded-2xl shadow-xl border border-[#EAD9CA] p-2 z-50 text-xs space-y-0.5">
            <div class="px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Pintasan Halaman</div>
            <a href="{{ url('/beranda') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold transition">Beranda Utama</a>
            <a href="{{ url('/katalog') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold transition">Katalog Produk</a>
            <a href="{{ url('/katalog?kategori=lab') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold transition">Layanan Lab & Pengujian</a>
            <a href="{{ url('/keranjang') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold transition">Keranjang Belanja</a>
            <a href="{{ url('/profil-pesanan') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold transition">Status Riwayat Pesanan</a>
            <a href="{{ url('/bantuan') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold transition">Pusat Bantuan</a>
          </div>
        </div>

        <span class="hidden sm:block w-px h-5 bg-[#EAD9CA]"></span>

        <!-- Keranjang Belanja -->
        @auth
          @php $navCartCount = (int) \App\Models\Keranjang::where('user_id', auth()->id())->sum('kuantitas'); @endphp
          <a href="{{ route('keranjang.index') }}" title="Keranjang Belanja" aria-label="Keranjang Belanja"
             class="relative w-9 h-9 rounded-full bg-[#FAF4EE] hover:bg-[#F2E4D7] border border-[#E7D4C5] text-[#04786B] flex items-center justify-center transition-all duration-200 hover:border-[#04786B]/40 {{ request()->is('keranjang*') ? 'ring-2 ring-[#04786B]/30' : '' }}">
            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
            @if ($navCartCount > 0)
              <span id="navCartCount" class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold flex items-center justify-center ring-2 ring-white">{{ $navCartCount > 99 ? '99+' : $navCartCount }}</span>
            @endif
          </a>
        @endauth

        <!-- Profil Pengguna / Auth Dinamis -->
        @auth
          @php
            $authUser = auth()->user();
            $initials = collect(explode(' ', trim($authUser->name)))
              ->filter()
              ->take(2)
              ->map(fn($w) => strtoupper(substr($w, 0, 1)))
              ->implode('');
            $roleLabels = [
              'dosen'     => 'Dosen PNJ',
              'mahasiswa' => 'Mahasiswa PNJ',
              'p3m'       => 'Admin Jurusan / P3M',
              'rtpu'      => 'Admin RTPU',
              'pimpinan'  => 'Pimpinan PNJ',
              'eksternal' => $authUser->jenis_akun === 'perusahaan' ? 'Mitra Perusahaan' : 'Pengguna Eksternal',
            ];
          @endphp
          <div class="hidden sm:flex items-center gap-2">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2.5 pl-1.5 pr-3.5 py-1 rounded-full bg-[#FAF4EE] border border-[#E7D4C5] hover:border-[#04786B] hover:bg-white transition-all duration-200">
              <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#04786B] to-[#035C52] text-white text-[11px] font-extrabold flex items-center justify-center">
                {{ $initials ?: 'PN' }}
              </div>
              <div class="text-left leading-tight">
                <div class="text-[11px] font-extrabold text-slate-900 max-w-[120px] truncate">{{ $authUser->name }}</div>
                <div class="text-[9px] text-[#04786B] font-semibold">{{ $roleLabels[$authUser->role] ?? ucfirst($authUser->role) }}</div>
              </div>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
              @csrf
              <button type="submit"
                      class="w-9 h-9 rounded-full text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-200 flex items-center justify-center transition"
                      title="Keluar" aria-label="Keluar">
                <i data-lucide="log-out" class="w-4 h-4"></i>
              </button>
            </form>
          </div>
        @else
          <div class="hidden sm:flex items-center gap-2">
            <a href="{{ route('login.sso') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold text-slate-700 bg-[#FAF4EE]/70 border border-[#E7D4C5] hover:text-[#04786B] hover:bg-[#FAF4EE] hover:border-[#04786B]/40 transition-all duration-200">
              <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#04786B]"></i>
              <span>SSO PNJ</span>
            </a>
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full text-xs font-extrabold text-white bg-[#04786B] hover:bg-[#036257] shadow-sm shadow-[#04786B]/25 hover:shadow-md hover:shadow-[#04786B]/30 hover:-translate-y-0.5 transition-all duration-200">
              <span>Masuk</span>
            </a>
          </div>
        @endauth

        <!-- Tombol Menu Mobile -->
        <button type="button" id="mobileMenuBtn"
                onclick="document.getElementById('mobileNavDrawer').classList.toggle('hidden')"
                class="lg:hidden w-9 h-9 rounded-full bg-[#FAF4EE] border border-[#E7D4C5] text-slate-700 flex items-center justify-center hover:text-[#04786B] transition"
                aria-label="Buka Menu">
          <i data-lucide="menu" class="w-4 h-4"></i>
        </button>

      </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobileNavDrawer" class="hidden lg:hidden border-t border-[#EAD9CA]/80 bg-white/95 backdrop-blur-md px-4 py-3 space-y-1.5">
      <a href="{{ url('/beranda') }}" class="block px-3.5 py-2 rounded-xl text-xs font-bold {{ $isBeranda ? 'bg-[#E6F4F1] text-[#04786B]' : 'text-slate-700 hover:bg-[#FAF4EE]' }}">Beranda</a>
      <a href="{{ url('/katalog') }}" class="block px-3.5 py-2 rounded-xl text-xs font-bold {{ $isKatalog ? 'bg-[#E6F4F1] text-[#04786B]' : 'text-slate-700 hover:bg-[#FAF4EE]' }}">Katalog Produk</a>
      <a href="{{ url('/katalog?kategori=lab') }}" class="block px-3.5 py-2 rounded-xl text-xs font-bold {{ $isLab ? 'bg-[#E6F4F1] text-[#04786B]' : 'text-slate-700 hover:bg-[#FAF4EE]' }}">Layanan Lab</a>
      <a href="{{ url('/tentang-kami') }}" class="block px-3.5 py-2 rounded-xl text-xs font-bold {{ $isTentang ? 'bg-[#E6F4F1] text-[#04786B]' : 'text-slate-700 hover:bg-[#FAF4EE]' }}">Tentang Kami</a>
      <div class="pt-2 mt-2 border-t border-[#EAD9CA]/70 flex items-center gap-2 sm:hidden">
        @auth
          <a href="{{ route('dashboard') }}" class="flex-1 text-center px-3.5 py-2 rounded-full text-xs font-bold bg-[#FAF4EE] border border-[#E7D4C5] text-[#04786B]">Dashboard</a>
          <form action="{{ route('logout') }}" method="POST" class="flex-1">
            @csrf
            <button type="submit" class="w-full px-3.5 py-2 rounded-full text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200">Keluar</button>
          </form>
        @else
          <a href="{{ route('login.sso') }}" class="flex-1 text-center px-3.5 py-2 rounded-full text-xs font-bold bg-[#FAF4EE] border border-[#E7D4C5] text-slate-700">SSO PNJ</a>
          <a href="{{ route('login') }}" class="flex-1 text-center px-3.5 py-2 rounded-full text-xs font-extrabold bg-[#04786B] text-white">Masuk</a>
        @endauth
      </div>
    </div>
  </header>

  <!-- MAIN PAGE CONTENT -->
  <main class="flex-1 pb-16">
    @if (session('success'))
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
          <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
          <span>{{ session('success') }}</span>
        </div>
      </div>
    @endif
    @if (session('error'))
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
          <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
          <span>{{ session('error') }}</span>
        </div>
      </div>
    @endif
    @yield('content')
  </main>

  <!-- GLOBAL FOOTER -->
  <footer class="bg-white border-t border-[#EAD9CA] text-xs text-slate-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      <div class="space-y-2.5">
        <div class="text-base font-extrabold text-slate-900">
          PNJ <span class="text-[#04786B]">PRIME</span>
        </div>
        <p class="text-[11px] text-slate-500 leading-relaxed">
          Pusat Hilirisasi Inovasi, Pengabdian Masyarakat, dan Layanan Riset Terapan Politeknik Negeri Jakarta dengan Tata Kelola BLU.
        </p>
      </div>

      <div class="space-y-2">
        <h4 class="font-bold text-slate-900">Sentra Bisnis & Layanan RTPU</h4>
        <p class="text-[11px] text-slate-500 leading-relaxed">
          Gedung Direktorat Lt. 2, Unit Terpadu PNJ, Kampus UI Depok, Jawa Barat 16425
        </p>
        <p class="text-[11px] text-[#04786B] font-semibold">halo@prime.pnj.ac.id</p>
      </div>

      <div class="space-y-2">
        <h4 class="font-bold text-slate-900">Navigasi Cepat Platform</h4>
        <ul class="space-y-1.5 text-[11px]">
          <li><a href="{{ url('/katalog') }}" class="hover:text-[#04786B]">Katalog Produk & Jasa Lab</a></li>
          <li><a href="{{ url('/profil-pesanan') }}" class="hover:text-[#04786B]">Lacak Riwayat Pesanan & BAST</a></li>
          <li><a href="{{ url('/tentang-kami') }}" class="hover:text-[#04786B]">Profil UPA-RTPU PNJ</a></li>
        </ul>
      </div>

      <div class="space-y-2">
        <h4 class="font-bold text-slate-900">Informasi & Bantuan</h4>
        <ul class="space-y-1.5 text-[11px]">
          <li><a href="{{ url('/bantuan') }}" class="hover:text-[#04786B]">Panduan Pembayaran BLU & FAQ</a></li>
          <li><a href="{{ url('/keranjang') }}" class="hover:text-[#04786B]">Keranjang Belanja</a></li>
        </ul>
      </div>
    </div>

    <div class="border-t border-slate-100 py-4 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-400">
      <span>© 2026 Politeknik Negeri Jakarta - Unit Pelaksana Teknis Bisnis dan RTPU PNJ</span>
      <div class="flex items-center gap-4">
        <a href="{{ url('/tentang-kami') }}" class="hover:text-slate-600">Kebijakan Privasi</a>
        <a href="{{ url('/bantuan') }}" class="hover:text-slate-600">Syarat & Ketentuan</a>
      </div>
    </div>
  </footer>

  <script>
    lucide.createIcons();

    // Scroll reveal animasi halus untuk setiap section di main
    document.addEventListener('DOMContentLoaded', function () {
      const sections = document.querySelectorAll('main section');
      if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('is-visible');
              io.unobserve(entry.target);
            }
          });
        }, { threshold: 0.08 });

        sections.forEach((sec, idx) => {
          sec.classList.add('pnj-reveal');
          if (idx === 0) {
            requestAnimationFrame(() => sec.classList.add('is-visible'));
          } else {
            io.observe(sec);
          }
        });
      }
    });

    // Tutup dropdown saat klik di luar
    document.addEventListener('click', function (e) {
      const menu = document.getElementById('pageSwitcherMenu');
      if (menu && !menu.contains(e.target) && !e.target.closest('button')) {
        menu.classList.add('hidden');
      }
    });
  </script>
  @include('partials.confirm-modal')
  @stack('scripts')
</body>
</html>