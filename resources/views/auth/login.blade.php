<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - PNJ Prime</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #FBF0E6;
      background-image:
        radial-gradient(at 15% 15%, rgba(4, 120, 107, 0.11) 0px, transparent 50%),
        radial-gradient(at 85% 20%, rgba(217, 119, 6, 0.08) 0px, transparent 45%),
        radial-gradient(rgba(4, 120, 107, 0.06) 1px, transparent 1px);
      background-size: 100% 100%, 100% 100%, 24px 24px;
    }
    @keyframes cardEnter {
      from { opacity: 0; transform: translateY(14px) scale(0.99); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }
    .auth-card { animation: cardEnter 0.45s cubic-bezier(0.16, 1, 0.3, 1) both; }
    @media (prefers-reduced-motion: reduce) { .auth-card { animation: none; } }
  </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-6 text-slate-800">

  <div class="w-full max-w-[440px] mb-3 flex items-center justify-between">
    <a href="{{ url('/beranda') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/80 hover:bg-white border border-[#EAD9CA] text-xs font-semibold text-slate-600 hover:text-[#04786B] shadow-2xs transition">
      <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
      <span>Kembali ke Beranda</span>
    </a>
  </div>

  <main class="auth-card w-full max-w-[440px] bg-white/95 backdrop-blur-sm rounded-3xl shadow-[0_18px_50px_rgba(15,23,42,0.08)] border border-[#F0DFD0] p-6 sm:p-8">

    <!-- Header -->
    <div class="flex flex-col items-center text-center">
      <div class="w-12 h-12 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center mb-3">
        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
      </div>
      <span class="text-[11px] font-bold tracking-widest text-[#04786B] uppercase">PNJ PRIME</span>
      <h1 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1 leading-snug">
        Selamat Datang di PNJ Prime
      </h1>
      <p class="text-xs text-slate-500 mt-1.5 max-w-[300px] leading-relaxed">
        Pusat Pelatihan, Sertifikasi, dan E-Commerce Edukasi PNJ
      </p>
    </div>

    <!-- Alert Error / Status dari Laravel -->
    @if (session()->has('url.intended') && \Illuminate\Support\Str::contains(session('url.intended'), ['checkout', 'keranjang', 'detail-produk']))
      <div class="mt-4 p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 flex items-start gap-2">
        <i data-lucide="shopping-cart" class="w-4 h-4 shrink-0 mt-0.5"></i>
        <span>Silakan <strong>masuk</strong> atau <strong>daftar akun</strong> terlebih dahulu untuk menambahkan item ke keranjang atau melanjutkan checkout. Setelah masuk, Anda akan diarahkan kembali.</span>
      </div>
    @endif

    @if (session('success'))
      <div class="mt-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">
        {{ session('success') }}
      </div>
    @endif

    @if (session('status'))
      <div class="mt-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-700">
        {{ session('status') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="mt-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-600 space-y-1">
        @foreach ($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    <!-- Tombol Login SSO PNJ -->
    <div class="mt-6">
      <a href="{{ Route::has('login.sso') ? route('login.sso') : url('/login-sso') }}"
         class="w-full bg-[#04786B] hover:bg-[#036257] text-white font-semibold text-sm py-3 px-4 rounded-xl flex items-center justify-center gap-2 transition shadow-sm">
        <i data-lucide="link-2" class="w-4 h-4"></i>
        <span>Login SSO PNJ</span>
      </a>
      <p class="text-[11px] text-slate-400 text-center mt-2">
        Civitas Akademika Internal (Dosen, Mahasiswa & Tendik)
      </p>
    </div>

    <!-- Divider -->
    <div class="relative my-6 flex items-center justify-center">
      <div class="border-t border-[#F2E2D5] w-full"></div>
      <span class="bg-white px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">ATAU</span>
      <div class="border-t border-[#F2E2D5] w-full"></div>
    </div>

    <!-- Header Eksternal -->
    <div class="flex items-center justify-between mb-4">
      <span class="text-[11px] font-bold text-slate-700 tracking-wide uppercase">
        Masuk Sebagai Pengguna Eksternal
      </span>
      <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-[#E6F4F1] text-[#04786B] text-[11px] font-semibold">
        <i data-lucide="building-2" class="w-3 h-3"></i>
        Eksternal
      </span>
    </div>

    <!-- Form Login Eksternal -->
    <form method="POST" action="{{ Route::has('login') ? route('login') : url('/login') }}" class="space-y-4">
      @csrf

      <div>
        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
            <i data-lucide="at-sign" class="w-4 h-4"></i>
          </span>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                 placeholder="nama@instansi.com atau email@domain.com"
                 class="w-full pl-10 pr-3.5 py-2.5 text-xs sm:text-sm bg-[#FFFDFB] border border-[#F0DFD3] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] placeholder:text-slate-400 transition" />
        </div>
      </div>

      <div>
        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
            <i data-lucide="lock" class="w-4 h-4"></i>
          </span>
          <input type="password" id="password" name="password" required
                 placeholder="••••••••"
                 class="w-full pl-10 pr-10 py-2.5 text-xs sm:text-sm bg-[#FFFDFB] border border-[#F0DFD3] rounded-xl focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] placeholder:text-slate-400 transition" />
          <button type="button" onclick="togglePassword('password', this)"
                  class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
            <i data-lucide="eye" class="w-4 h-4"></i>
          </button>
        </div>
      </div>

      <div class="flex items-center justify-between text-xs pt-0.5">
        <label class="inline-flex items-center gap-2 cursor-pointer text-slate-600 select-none">
          <input type="checkbox" name="remember" class="w-3.5 h-3.5 rounded border-[#E5CFC0] text-[#04786B] focus:ring-[#04786B]" />
          <span>Ingat Saya</span>
        </label>
        <a href="{{ Route::has('password.request') ? route('password.request') : '#' }}" class="font-semibold text-[#04786B] hover:underline">
          Lupa Kata Sandi?
        </a>
      </div>

      <button type="submit"
              class="w-full bg-[#04786B] hover:bg-[#036257] text-white font-semibold text-sm py-3 px-4 rounded-xl flex items-center justify-center gap-2 transition shadow-sm">
        <span>Masuk ke Akun</span>
        <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </button>
    </form>

    <!-- Register Link -->
    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
      <p class="text-xs text-slate-500">
        Belum punya akun?
        <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="font-semibold text-[#04786B] hover:underline">
          Daftar sebagai Pengguna Eksternal
        </a>
      </p>

      <div class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#FDF3EA] border border-[#F5E2D3] text-[11px] font-medium text-slate-600">
        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-[#04786B]"></i>
        <span>Tersertifikasi SSL • Keamanan Data PNJ</span>
      </div>

      {{-- Demo Akun (Dev Only) --}}
      @if(config('app.env') !== 'production')
        <details class="mt-5 text-left rounded-2xl bg-[#FAF4EE]/80 border border-[#EAD9CA] px-3.5 py-2.5">
          <summary class="text-[11px] font-bold text-slate-600 cursor-pointer hover:text-[#04786B] text-center select-none list-none flex items-center justify-center gap-1.5">
            <i data-lucide="wrench" class="w-3.5 h-3.5 text-[#04786B]"></i>
            <span>Akun Demo (Dev Only)</span>
          </summary>
          <div class="mt-3 overflow-x-auto">
            <table class="w-full text-[11px] text-slate-600">
              <thead>
                <tr class="border-b border-[#EAD9CA] text-slate-500">
                  <th class="text-left py-1.5 pr-2 font-bold">Role</th>
                  <th class="text-left py-1.5 pr-2 font-bold">Email</th>
                  <th class="text-left py-1.5 font-bold">Pass</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-[#F0DFD0]">
                @foreach([
                  ['Dosen', 'dosen@pnj.ac.id'],
                  ['Mahasiswa', 'mahasiswa@pnj.ac.id'],
                  ['P3M', 'p3m@pnj.ac.id'],
                  ['RTPU', 'rtpu@pnj.ac.id'],
                  ['Pimpinan', 'pimpinan@pnj.ac.id'],
                  ['Eksternal', 'eksternal@gmail.com'],
                ] as [$role, $em])
                  <tr class="cursor-pointer hover:bg-white/90 transition" onclick="fillLogin('{{ $em }}')">
                    <td class="py-1.5 pr-2 font-bold text-slate-800">{{ $role }}</td>
                    <td class="py-1.5 pr-2 font-mono text-[10px] text-[#04786B]">{{ $em }}</td>
                    <td class="py-1.5 font-mono text-[10px] text-slate-500">password123</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
            <p class="text-[10px] text-slate-400 mt-2 text-center">Klik salah satu baris untuk mengisi email & kata sandi otomatis.</p>
          </div>
        </details>
      @endif
    </div>
  </main>

  <footer class="mt-5 text-center">
    <p class="text-[11px] text-slate-500 font-medium">
      Politeknik Negeri Jakarta • Platform Pembelajaran Resmi
    </p>
  </footer>

  <script>
    lucide.createIcons();
    function fillLogin(email) {
      document.getElementById('email').value = email;
      document.getElementById('password').value = 'password123';
    }
    function togglePassword(inputId, btn) {
      const input = document.getElementById(inputId);
      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      btn.innerHTML = `<i data-lucide="${isPassword ? 'eye-off' : 'eye'}" class="w-4 h-4"></i>`;
      lucide.createIcons();
    }
  </script>
</body>
</html>