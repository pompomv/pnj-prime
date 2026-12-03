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

  <!-- TOP GLOBAL NAVBAR (SESUAI GAMBAR FIGMA) -->
  <header class="sticky top-0 z-50 bg-white/85 backdrop-blur-md border-b border-[#EAD9CA]/80 shadow-[0_2px_16px_rgba(15,23,42,0.03)]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between gap-4">

      <!-- 1. Brand Logo Kiri -->
      <a href="{{ url('/beranda') }}" class="flex items-center gap-3 shrink-0">
        <div class="w-10 h-10 rounded-xl bg-[#04786B] text-white font-extrabold text-sm flex items-center justify-center shadow-xs">
          PNJ
        </div>
        <div class="leading-tight">
          <div class="text-sm font-extrabold tracking-tight text-slate-900 flex items-center gap-1.5">
            <span>PNJ PRIME</span>
            <span class="hidden sm:inline-block px-2 py-0.5 rounded-md bg-[#FAF4EE] text-[#04786B] text-[9px] font-bold border border-[#E7D4C5]">
              E-Commerce & Pendidikan
            </span>
          </div>
          <div class="text-[9px] font-semibold uppercase tracking-wider text-slate-400">
            UPA-RTPU Politeknik Negeri Jakarta
          </div>
        </div>
      </a>

      <!-- 2. Kotak Pencarian (Search Bar) di Tengah (Persis Seperti Gambar) -->
      <form action="{{ url('/katalog') }}" method="GET" class="hidden md:flex flex-1 max-w-md mx-4">
        <div class="relative w-full">
          <input type="text" name="q" value="{{ request('q') }}"
                 placeholder="Cari produk inovasi, alat riset, atau pengujian..."
                 class="w-full pl-10 pr-4 py-2 text-xs rounded-xl bg-[#FAF4EE] border border-[#E7D4C5] focus:outline-none focus:border-[#04786B] text-slate-800 shadow-2xs" />
          <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
        </div>
      </form>

      <!-- 3. Menu Teks Navigasi Utama & Profil Kanan -->
      <div class="flex items-center gap-4 shrink-0">
        
        <!-- Menu Text Links (Sesuai Gambar) -->
        <nav class="hidden lg:flex items-center gap-4 text-xs font-bold text-slate-700">
          <a href="{{ url('/beranda') }}" class="hover:text-[#04786B] transition {{ request()->is('beranda') || request()->is('/') ? 'text-[#04786B]' : '' }}">Beranda</a>
          <a href="{{ url('/katalog') }}" class="hover:text-[#04786B] transition {{ (request()->is('katalog*') && request('kategori') !== 'lab') || request()->is('katalog-inovasi*') ? 'text-[#04786B]' : '' }}">Katalog Produk</a>
          <a href="{{ url('/katalog?kategori=lab') }}" class="hover:text-[#04786B] transition {{ (request()->is('katalog*') && request('kategori') === 'lab') || request()->is('layanan-lab*') ? 'text-[#04786B]' : '' }}">Layanan Lab</a>
          <a href="{{ url('/tentang-kami') }}" class="hover:text-[#04786B] transition {{ request()->is('tentang-kami*') ? 'text-[#04786B]' : '' }}">Tentang Kami</a>
        </nav>

        <!-- Dropdown Menu Navigasi Preview Halaman Lain -->
        <div class="relative">
          <button type="button" onclick="document.getElementById('pageSwitcherMenu').classList.toggle('hidden')"
                  class="p-2 rounded-xl bg-[#FAF4EE] hover:bg-[#F2E4D7] border border-[#E7D4C5] text-slate-700 transition" title="Menu Navigasi Halaman">
            <i data-lucide="layout-grid" class="w-4 h-4 text-[#04786B]"></i>
          </button>

          <div id="pageSwitcherMenu"
               class="hidden absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border border-[#EAD9CA] p-2 z-50 text-xs space-y-0.5">
            <div class="px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Pintasan Halaman</div>
            <a href="{{ url('/beranda') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold">Beranda Utama</a>
            <a href="{{ url('/katalog') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold">Katalog Produk</a>
            <a href="{{ url('/detail-produk') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold">Detail Produk (Ready Stock)</a>
            <a href="{{ url('/detail-produk-po') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold">Detail Produk (PO & Sewa)</a>
            <a href="{{ url('/checkout') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold">Checkout & Pembayaran</a>
            <a href="{{ url('/profil-pesanan') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold">Status Riwayat Pesanan</a>
            <a href="{{ url('/bantuan') }}" class="block px-3 py-2 rounded-xl hover:bg-[#E6F4F1] hover:text-[#04786B] font-semibold">Pusat Bantuan</a>
            <a href="{{ url('/preview-404') }}" class="block px-3 py-2 rounded-xl hover:bg-rose-50 hover:text-rose-600 font-semibold">Error 404</a>
          </div>
        </div>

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
              'rtpu'      => 'Admin RTPU (Super Admin)',
              'pimpinan'  => 'Pimpinan PNJ',
              'eksternal' => $authUser->jenis_akun === 'perusahaan' ? 'Mitra Perusahaan' : 'Pengguna Eksternal',
            ];
          @endphp
          <div class="hidden sm:flex items-center gap-2">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-xl bg-[#FAF4EE] border border-[#E7D4C5] hover:border-[#04786B] transition">
              <div class="w-7 h-7 rounded-lg bg-[#04786B] text-white text-xs font-extrabold flex items-center justify-center">
                {{ $initials ?: 'PN' }}
              </div>
              <div class="text-left">
                <div class="text-[11px] font-extrabold text-slate-900 leading-none">{{ $authUser->name }}</div>
                <div class="text-[9px] text-[#04786B] font-semibold mt-0.5">{{ $roleLabels[$authUser->role] ?? ucfirst($authUser->role) }}</div>
              </div>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
              @csrf
              <button type="submit" class="px-2.5 py-2 rounded-xl text-[11px] font-bold text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition" title="Keluar">
                Keluar
              </button>
            </form>
          </div>
        @else
          <div class="hidden sm:flex items-center gap-2">
            <a href="{{ route('login.sso') }}" class="px-3 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-[#04786B] hover:bg-[#FAF4EE] transition">
              SSO PNJ
            </a>
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-xs font-extrabold text-white bg-[#04786B] hover:bg-[#036257] transition shadow-xs">
              Masuk
            </a>
          </div>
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
          <li><a href="{{ url('/checkout') }}" class="hover:text-[#04786B]">Halaman Checkout & Invoice</a></li>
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
  @stack('scripts')
</body>
</html>