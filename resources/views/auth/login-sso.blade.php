<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login SSO PNJ - PNJ Prime</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #FBF0E6;
      background-image:
        radial-gradient(at 10% 10%, rgba(4, 120, 107, 0.12) 0px, transparent 50%),
        radial-gradient(at 90% 85%, rgba(217, 119, 6, 0.08) 0px, transparent 45%),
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
      <div class="relative w-12 h-12 rounded-xl bg-[#FDF2E9] text-slate-800 flex items-center justify-center mb-3">
        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
        <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-[#04786B] text-white flex items-center justify-center ring-2 ring-white">
          <i data-lucide="check" class="w-2.5 h-2.5"></i>
        </span>
      </div>

      <span class="inline-block px-3 py-1 rounded-full bg-[#FBECE0] text-[#8C5E35] text-[10px] font-bold tracking-wider uppercase">
        Portal Single Sign-On (SSO)
      </span>

      <h1 class="text-xl font-bold text-slate-900 mt-2.5 tracking-tight">PNJ PRIME</h1>
      <p class="text-xs text-slate-500 mt-1.5 max-w-[310px] leading-relaxed">
        Gunakan Nomor Induk Mahasiswa (NIM) atau NIP/NIDN beserta kata sandi akun SSO kampus Anda.
      </p>
    </div>

    @if ($errors->any())
      <div class="mt-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-600 space-y-1">
        @foreach ($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    @endif

    <!-- Form Login SSO -->
    <form method="POST" action="{{ Route::has('login.sso.submit') ? route('login.sso.submit') : url('/login-sso') }}" class="mt-6 space-y-4">
      @csrf

      <div>
        <label for="nim" class="block text-xs font-semibold text-slate-700 mb-1.5">
          Nomor Induk Mahasiswa (NIM) / NIP / NIDN
        </label>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
            <i data-lucide="id-card" class="w-4 h-4"></i>
          </span>
          <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required autofocus
                 placeholder="Contoh: 2107411001 atau NIP Dosen"
                 class="w-full pl-10 pr-3.5 py-2.5 text-xs sm:text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] placeholder:text-slate-400 transition" />
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between mb-1.5">
          <label for="ssoPassword" class="text-xs font-semibold text-slate-700">
            Kata Sandi (Password) SSO
          </label>
          <a href="#" class="text-xs font-semibold text-[#04786B] hover:underline">Lupa Kata Sandi?</a>
        </div>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
            <i data-lucide="lock" class="w-4 h-4"></i>
          </span>
          <input type="password" id="ssoPassword" name="password" required
                 placeholder="Masukkan kata sandi SSO Anda"
                 class="w-full pl-10 pr-10 py-2.5 text-xs sm:text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] placeholder:text-slate-400 transition" />
          <button type="button" onclick="togglePassword('ssoPassword', this)"
                  class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
            <i data-lucide="eye" class="w-4 h-4"></i>
          </button>
        </div>
      </div>

      <div class="pt-0.5">
        <label class="inline-flex items-center gap-2 cursor-pointer text-xs text-slate-600 select-none">
          <input type="checkbox" name="remember" class="w-3.5 h-3.5 rounded border-slate-300 text-[#04786B] focus:ring-[#04786B]" />
          <span>Ingat perangkat ini selama 30 hari</span>
        </label>
      </div>

      <button type="submit"
              class="w-full bg-[#04786B] hover:bg-[#036257] text-white font-semibold text-sm py-3 px-4 rounded-xl flex items-center justify-center gap-2 transition shadow-sm">
        <span>Masuk SSO Kampus</span>
        <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </button>
    </form>

    <!-- Divider -->
    <div class="relative my-5 flex items-center justify-center">
      <div class="border-t border-slate-100 w-full"></div>
      <span class="bg-white px-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">ATAU</span>
      <div class="border-t border-slate-100 w-full"></div>
    </div>

    <!-- Back to External Login -->
    <a href="{{ Route::has('login') ? route('login') : url('/login') }}"
       class="w-full bg-[#F8EAE0] hover:bg-[#F3DFD1] text-[#6B4625] font-semibold text-xs py-3 px-4 rounded-xl flex items-center justify-center gap-2 transition">
      <i data-lucide="building-2" class="w-4 h-4"></i>
      <span>Bukan Civitas Akademika? Masuk Akun Tamu / Mitra</span>
    </a>

    <!-- Server Status -->
    <div class="mt-5 px-3.5 py-2.5 rounded-xl bg-[#FDF4EC] border border-[#F5E4D6] flex items-center justify-between text-[11px]">
      <div class="flex items-center gap-2 font-medium text-slate-700">
        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
        <span>Server SSO PNJ Aktif • TLS 1.3</span>
      </div>
      <a href="#" class="inline-flex items-center gap-1 font-semibold text-[#04786B] hover:underline">
        <span>Pusat Bantuan UPT TIK</span>
        <i data-lucide="external-link" class="w-3 h-3"></i>
      </a>
    </div>

    {{-- Demo Akun SSO (Dev Only) --}}
    @if(config('app.env') !== 'production')
      <details class="mt-4 text-left rounded-2xl bg-[#FAF4EE]/80 border border-[#EAD9CA] px-3.5 py-2.5">
        <summary class="text-[11px] font-bold text-slate-600 cursor-pointer hover:text-[#04786B] text-center select-none list-none flex items-center justify-center gap-1.5">
          <i data-lucide="wrench" class="w-3.5 h-3.5 text-[#04786B]"></i>
          <span>Akun Demo SSO (Dev Only)</span>
        </summary>
        <div class="mt-3 overflow-x-auto">
          <table class="w-full text-[11px] text-slate-600">
            <thead>
              <tr class="border-b border-[#EAD9CA] text-slate-500">
                <th class="text-left py-1.5 pr-2 font-bold">Role</th>
                <th class="text-left py-1.5 pr-2 font-bold">Email / Akun</th>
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
              ] as [$role, $em])
                <tr class="cursor-pointer hover:bg-white/90 transition" onclick="fillSsoLogin('{{ $em }}')">
                  <td class="py-1.5 pr-2 font-bold text-slate-800">{{ $role }}</td>
                  <td class="py-1.5 pr-2 font-mono text-[10px] text-[#04786B]">{{ $em }}</td>
                  <td class="py-1.5 font-mono text-[10px] text-slate-500">password123</td>
                </tr>
              @endforeach
            </tbody>
          </table>
          <p class="text-[10px] text-slate-400 mt-2 text-center">Klik salah satu baris untuk isi otomatis.</p>
        </div>
      </details>
    @endif
  </main>

  <footer class="mt-5 text-center space-y-1">
    <p class="text-[11px] font-semibold text-slate-600">
      © 2025 Politeknik Negeri Jakarta • Single Sign-On Terintegrasi
    </p>
    <div class="flex items-center justify-center gap-3 text-[11px] text-slate-400">
      <a href="#" class="hover:text-slate-600">Panduan Akun</a>
      <span>•</span>
      <a href="#" class="hover:text-slate-600">Kebijakan Privasi</a>
      <span>•</span>
      <a href="#" class="hover:text-slate-600">Status Layanan</a>
    </div>
  </footer>

  <script>
    lucide.createIcons();
    function fillSsoLogin(email) {
      document.getElementById('nim').value = email;
      document.getElementById('ssoPassword').value = 'password123';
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