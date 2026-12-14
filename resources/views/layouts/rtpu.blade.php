<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Dashboard Admin RTPU - PNJ Prime')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FBF0E6; color: #1E293B; }</style>
  @stack('styles')
</head>
<body class="min-h-screen flex bg-[#FBF0E6] text-slate-800 antialiased">

  @if (auth()->check() && auth()->user()->isP3m())
    @include('p3m.partials.sidebar', ['active' => $activeMenu ?? 'dashboard'])
  @elseif (auth()->check() && auth()->user()->isPimpinan())
    @include('pimpinan.partials.sidebar', ['active' => $activeMenu ?? 'dashboard'])
  @else
    @include('rtpu.partials.sidebar', ['active' => $activeMenu ?? 'inventaris'])
  @endif

  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-[#FBF0E6]/95 backdrop-blur border-b border-[#EAD9CA] px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30 print:hidden">
      <nav class="flex items-center gap-1.5 text-xs text-slate-500 font-medium">
        <span>Sentra Bisnis &amp; Inovasi</span>
        <span>&gt;</span>
        <span class="text-[#04786B] font-bold">{{ $breadcrumb ?? 'Dashboard RTPU' }}</span>
      </nav>
      <a href="{{ route('dashboard') }}" class="px-3.5 py-1.5 rounded-xl bg-white border border-[#EAD9CA] text-xs font-bold text-[#04786B] hover:bg-[#FAF4EE] transition">
        Dashboard RTPU
      </a>
    </header>

    <main class="p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
      @if (session('success'))
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
          <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
          <span>{{ session('success') }}</span>
        </div>
      @endif
      @if (session('error'))
        <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2">
          <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
          <span>{{ session('error') }}</span>
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  @include('partials.confirm-modal')
  <script>lucide.createIcons();</script>
  @stack('scripts')
</body>
</html>
