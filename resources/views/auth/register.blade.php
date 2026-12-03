<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registrasi Akun - PNJ Prime</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #FBF0E6;
      background-image:
        radial-gradient(at 10% 10%, rgba(4, 120, 107, 0.10) 0px, transparent 48%),
        radial-gradient(at 90% 15%, rgba(217, 119, 6, 0.08) 0px, transparent 45%),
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
<body class="min-h-screen flex flex-col items-center justify-center p-4 sm:py-10 sm:px-6 text-slate-800">

  <div class="w-full max-w-[640px] mb-3 flex items-center justify-between">
    <a href="{{ url('/beranda') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/80 hover:bg-white border border-[#EAD9CA] text-xs font-semibold text-slate-600 hover:text-[#04786B] shadow-2xs transition">
      <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
      <span>Kembali ke Beranda</span>
    </a>
    <span class="text-[11px] font-semibold text-slate-500">Registrasi Mitra &amp; Publik</span>
  </div>

  <main class="auth-card w-full max-w-[640px] bg-white/95 backdrop-blur-sm rounded-3xl shadow-[0_18px_50px_rgba(15,23,42,0.08)] border border-[#F0DFD0] p-6 sm:p-9">

    <!-- Top Brand Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
          <i data-lucide="graduation-cap" class="w-5 h-5"></i>
        </div>
        <div>
          <div class="text-sm font-bold text-slate-900 leading-tight">PNJ PRIME</div>
          <div class="text-[10px] font-semibold text-slate-400 tracking-wider uppercase">
            Direktorat Kerjasama & Pendidikan Vokasi
          </div>
        </div>
      </div>

      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FDF2E9] border border-[#F5E2D3] text-[11px] font-semibold text-slate-700">
        <span class="w-1.5 h-1.5 rounded-full bg-[#04786B]"></span>
        <span id="portalBadgeText">Portal Registrasi Akun</span>
      </span>
    </div>

    <!-- Title & Subtitle -->
    <div class="mt-6">
      <h1 id="pageTitle" class="text-xl sm:text-2xl font-bold text-slate-900">
        Daftar Akun PNJ Prime
      </h1>
      <p id="pageSubtitle" class="text-xs text-slate-500 mt-1.5 leading-relaxed">
        Lengkapi data identitas dan verifikasi dokumen (KYC) untuk mulai mengakses pelatihan, sertifikasi vokasi, dan layanan riset Politeknik Negeri Jakarta.
      </p>
    </div>

    @if ($errors->any())
      <div class="mt-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-600 space-y-1">
        @foreach ($errors->all() as $error)
          <p>• {{ $error }}</p>
        @endforeach
      </div>
    @endif

    <hr class="my-6 border-slate-100" />

    <!-- Switcher Jenis Akun -->
    <div>
      <p class="text-xs font-bold text-slate-700 text-center mb-3">Pilih Jenis Akun Pendaftaran</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 p-1.5 rounded-xl bg-[#FAF3EC] border border-[#F2E2D5]">
        <button type="button" id="btnPersonal" onclick="switchAccountType('personal')"
                class="flex items-start gap-3 p-3.5 rounded-lg text-left transition bg-white border-2 border-[#04786B] shadow-sm">
          <div id="iconPersonal" class="w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0 mt-0.5">
            <i data-lucide="user" class="w-4 h-4"></i>
          </div>
          <div>
            <div id="titlePersonal" class="text-xs font-bold text-[#04786B]">Personal / Individu</div>
            <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">
              Untuk mahasiswa, alumni, profesional, & publik umum
            </p>
          </div>
        </button>

        <button type="button" id="btnCompany" onclick="switchAccountType('perusahaan')"
                class="flex items-start gap-3 p-3.5 rounded-lg text-left transition bg-transparent border-2 border-transparent hover:bg-white/60">
          <div id="iconCompany" class="w-8 h-8 rounded-lg bg-white text-slate-600 flex items-center justify-center shrink-0 mt-0.5 border border-slate-200/60">
            <i data-lucide="building-2" class="w-4 h-4"></i>
          </div>
          <div>
            <div id="titleCompany" class="text-xs font-bold text-slate-800">Perusahaan / Mitra Industri</div>
            <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">
              Untuk badan usaha, institusi riset, vendor & mitra industri
            </p>
          </div>
        </button>
      </div>
    </div>

    <!-- Form Registrasi -->
    <form method="POST" action="{{ Route::has('register') ? route('register') : url('/register') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
      @csrf
      <input type="hidden" name="tipe_akun" id="tipeAkun" value="{{ old('tipe_akun', 'personal') }}" />

      <!-- Section 1: Informasi Akun Utama / PIC -->
      <div>
        <div class="flex items-center gap-2 mb-4">
          <i data-lucide="user-plus" class="w-4 h-4 text-[#04786B]"></i>
          <h2 id="sec1Title" class="text-sm font-bold text-slate-800">1. Informasi Akun Utama</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label id="lblFullName" class="block text-xs font-semibold text-slate-700 mb-1.5">
              Nama Lengkap (Sesuai KTP) <span class="text-rose-500">*</span>
            </label>
            <input type="text" id="inpFullName" name="name" value="{{ old('name') }}" required placeholder="misal: Budi Santoso, S.T."
                   class="w-full px-3.5 py-2.5 text-xs bg-[#F5F6F8] border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] transition" />
          </div>

          <div>
            <label id="lblEmail" class="block text-xs font-semibold text-slate-700 mb-1.5">
              Alamat Email Aktif <span class="text-rose-500">*</span>
            </label>
            <input type="email" id="inpEmail" name="email" value="{{ old('email') }}" required placeholder="nama@domain.com atau corporate"
                   class="w-full px-3.5 py-2.5 text-xs bg-[#F5F6F8] border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] transition" />
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
              Kata Sandi <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
              <input type="password" id="regPass" name="password" required minlength="8" placeholder="Minimal 8 karakter"
                     class="w-full pl-3.5 pr-10 py-2.5 text-xs bg-[#F5F6F8] border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] transition" />
              <button type="button" onclick="togglePassword('regPass', this)"
                      class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                <i data-lucide="eye" class="w-4 h-4"></i>
              </button>
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
              Konfirmasi Kata Sandi <span class="text-rose-500">*</span>
            </label>
            <div class="relative">
              <input type="password" id="regConfirmPass" name="password_confirmation" required minlength="8" placeholder="Ulangi kata sandi"
                     class="w-full pl-3.5 pr-10 py-2.5 text-xs bg-[#F5F6F8] border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] transition" />
              <button type="button" onclick="togglePassword('regConfirmPass', this)"
                      class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                <i data-lucide="eye" class="w-4 h-4"></i>
              </button>
            </div>
          </div>
        </div>
      </div>

      <hr class="border-slate-100" />

      <!-- Section 2A: Personal KYC -->
      <div id="personalSection" class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <i data-lucide="id-card" class="w-4 h-4 text-[#04786B]"></i>
            <h2 class="text-sm font-bold text-slate-800">2. Identitas Personal & Verifikasi</h2>
          </div>
          <span class="px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-semibold">
            Personal / Peneliti Mandiri
          </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
              Nomor Induk Kependudukan (NIK / KTP) <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" placeholder="16 Digit NIK KTP Resmi"
                   class="w-full px-3.5 py-2.5 text-xs bg-[#F5F6F8] border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] transition" />
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
              NPWP Pribadi (Format 16 Digit) <span class="font-normal text-slate-400">(Opsional / Wajib Pajak)</span>
            </label>
            <input type="text" name="npwp_pribadi" value="{{ old('npwp_pribadi') }}" maxlength="16" placeholder="16 Digit NPWP Pribadi (Opsional)"
                   class="w-full px-3.5 py-2.5 text-xs bg-[#F5F6F8] border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] transition" />
            <p class="text-[10px] text-slate-400 mt-1.5 leading-relaxed">
              Digunakan untuk bukti potong pajak / administrasi pelatihan bersertifikat & honorarium riset.
            </p>
          </div>
        </div>

        <div class="pt-1">
          <label class="block text-xs font-semibold text-slate-700 mb-2">
            Unggah Dokumen Identitas & Pajak Pribadi <span class="text-rose-500">*</span>
          </label>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <label class="cursor-pointer rounded-xl border border-dashed border-[#DFC7B6] bg-[#FDF8F3] hover:bg-[#FAF0E6] p-4 flex flex-col items-center justify-center text-center transition">
              <div class="w-9 h-9 rounded-full bg-[#E6F4F1] text-[#04786B] flex items-center justify-center mb-2">
                <i data-lucide="id-card" class="w-4 h-4"></i>
              </div>
              <span class="text-xs font-semibold text-slate-800">Unggah Foto KTP / Paspor <span class="text-rose-500">*</span></span>
              <span id="fileKtpLabel" class="text-[10px] text-slate-400 mt-0.5">Format JPG, PNG, PDF (Maks. 5MB)</span>
              <input type="file" name="dokumen_ktp" accept=".jpg,.jpeg,.png,.pdf" class="hidden" onchange="updateFileName(this, 'fileKtpLabel')" />
            </label>

            <label class="cursor-pointer rounded-xl border border-dashed border-[#DFC7B6] bg-[#FDF8F3] hover:bg-[#FAF0E6] p-4 flex flex-col items-center justify-center text-center transition">
              <div class="w-9 h-9 rounded-full bg-[#FBECE0] text-[#8C5E35] flex items-center justify-center mb-2">
                <i data-lucide="file-text" class="w-4 h-4"></i>
              </div>
              <span class="text-xs font-semibold text-slate-800">Unggah Foto / Salinan NPWP Pribadi</span>
              <span class="text-[10px] text-slate-400">(Opsional)</span>
              <span id="fileNpwpPersonalLabel" class="text-[10px] text-slate-400 mt-0.5">Format JPG, PNG, PDF (Maks. 5MB)</span>
              <input type="file" name="dokumen_npwp_pribadi" accept=".jpg,.jpeg,.png,.pdf" class="hidden" onchange="updateFileName(this, 'fileNpwpPersonalLabel')" />
            </label>
          </div>
        </div>
      </div>

      <!-- Section 2B & 3: Perusahaan KYC -->
      <div id="companySection" class="hidden space-y-6">
        <div class="space-y-4">
          <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
              <i data-lucide="building-2" class="w-4 h-4 text-[#04786B]"></i>
              <h2 class="text-sm font-bold text-slate-800">2. Legalitas & Profil Perusahaan</h2>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-semibold">
              Badan Usaha / Institusi
            </span>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
              Nama Resmi Perusahaan <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}" placeholder="PT Rekayasa Teknologi Nusantara"
                   class="w-full px-3.5 py-2.5 text-xs bg-[#F5F6F8] border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] transition" />
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                Nomor Induk Berusaha (NIB 13 Digit) <span class="text-rose-500">*</span>
              </label>
              <input type="text" name="nib" value="{{ old('nib') }}" maxlength="13" placeholder="13 Digit Angka Resmi OSS"
                     class="w-full px-3.5 py-2.5 text-xs bg-[#F5F6F8] border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] transition" />
            </div>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                NPWP Perusahaan (Format 16 Digit) <span class="text-rose-500">*</span>
              </label>
              <input type="text" name="npwp_perusahaan" value="{{ old('npwp_perusahaan') }}" maxlength="16" placeholder="16 Digit NPWP Resmi Ditjen Pajak"
                     class="w-full px-3.5 py-2.5 text-xs bg-[#F5F6F8] border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] transition" />
            </div>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">
              Alamat Domisili Kantor / Instansi <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="alamat_perusahaan" value="{{ old('alamat_perusahaan') }}" placeholder="Alamat lengkap gedung, jalan, kota, dan kode pos"
                   class="w-full px-3.5 py-2.5 text-xs bg-[#F5F6F8] border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#04786B]/20 focus:border-[#04786B] transition" />
          </div>
        </div>

        <hr class="border-slate-100" />

        <div>
          <div class="flex items-center gap-2 mb-3">
            <i data-lucide="folder-check" class="w-4 h-4 text-[#04786B]"></i>
            <h2 class="text-sm font-bold text-slate-800">3. Unggah Dokumen Legalitas Perusahaan</h2>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <label class="cursor-pointer rounded-xl border border-dashed border-[#DFC7B6] bg-[#FDF8F3] hover:bg-[#FAF0E6] p-4 flex flex-col items-center justify-center text-center transition">
              <div class="w-9 h-9 rounded-full bg-[#E6F4F1] text-[#04786B] flex items-center justify-center mb-2">
                <i data-lucide="file-badge" class="w-4 h-4"></i>
              </div>
              <span class="text-xs font-semibold text-slate-800">Unggah NPWP Perusahaan <span class="text-rose-500">*</span></span>
              <span id="fileNpwpCompLabel" class="text-[10px] text-slate-400 mt-0.5">Format JPG, PNG, PDF (Maks. 5MB)</span>
              <input type="file" name="dokumen_npwp_perusahaan" accept=".jpg,.jpeg,.png,.pdf" class="hidden" onchange="updateFileName(this, 'fileNpwpCompLabel')" />
            </label>

            <label class="cursor-pointer rounded-xl border border-dashed border-[#DFC7B6] bg-[#FDF8F3] hover:bg-[#FAF0E6] p-4 flex flex-col items-center justify-center text-center transition">
              <div class="w-9 h-9 rounded-full bg-[#FBECE0] text-[#8C5E35] flex items-center justify-center mb-2">
                <i data-lucide="file-text" class="w-4 h-4"></i>
              </div>
              <span class="text-xs font-semibold text-slate-800">Unggah NIB / Akta Perusahaan <span class="text-rose-500">*</span></span>
              <span id="fileNibLabel" class="text-[10px] text-slate-400 mt-0.5">Format PDF resmi OSS/Kemenkumham (Maks. 10MB)</span>
              <input type="file" name="dokumen_nib" accept=".pdf" class="hidden" onchange="updateFileName(this, 'fileNibLabel')" />
            </label>
          </div>
        </div>
      </div>

      <hr class="border-slate-100" />

      <label class="flex items-start gap-2.5 cursor-pointer text-xs text-slate-600 select-none">
        <input type="checkbox" name="terms" required class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#04786B] focus:ring-[#04786B]" />
        <span id="agreementText" class="leading-relaxed">
          Saya menyetujui <a href="#" class="font-semibold text-[#04786B] underline">Syarat & Ketentuan</a> serta Kebijakan Privasi PNJ Prime.
        </span>
      </label>

      <button type="submit"
              class="w-full bg-[#04786B] hover:bg-[#036257] text-white font-semibold text-sm py-3 px-4 rounded-xl flex items-center justify-center gap-2 transition shadow-sm">
        <span id="submitBtnText">Daftar Sekarang</span>
        <i data-lucide="arrow-right" class="w-4 h-4"></i>
      </button>
    </form>

    <!-- Bottom Card Footer -->
    <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px]">
      <p class="text-slate-500">
        Sudah memiliki akun?
        <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="font-semibold text-[#04786B] hover:underline">Masuk di sini</a>
      </p>
      <div class="flex items-start sm:items-center gap-1.5 text-slate-400">
        <i data-lucide="shield-check" class="w-4 h-4 text-[#04786B] shrink-0"></i>
        <span id="securityFooterText">Tersertifikasi SSL • Keamanan Data PNJ Terjamin</span>
      </div>
    </div>
  </main>

  <footer class="mt-5 text-center">
    <p class="text-[11px] text-slate-500 font-medium">
      Politeknik Negeri Jakarta • Platform Pembelajaran Resmi
    </p>
  </footer>

  <script>
    lucide.createIcons();

    function togglePassword(inputId, btn) {
      const input = document.getElementById(inputId);
      const isPassword = input.type === 'password';
      input.type = isPassword ? 'text' : 'password';
      btn.innerHTML = `<i data-lucide="${isPassword ? 'eye-off' : 'eye'}" class="w-4 h-4"></i>`;
      lucide.createIcons();
    }

    function updateFileName(input, labelId) {
      const label = document.getElementById(labelId);
      if (input.files && input.files.length > 0) {
        label.textContent = 'File dipilih: ' + input.files[0].name;
        label.classList.remove('text-slate-400');
        label.classList.add('text-[#04786B]', 'font-semibold');
      }
    }

    function switchAccountType(type) {
      const isPersonal = type === 'personal';
      document.getElementById('tipeAkun').value = type;

      const btnPersonal = document.getElementById('btnPersonal');
      const btnCompany = document.getElementById('btnCompany');
      const iconPersonal = document.getElementById('iconPersonal');
      const iconCompany = document.getElementById('iconCompany');
      const titlePersonal = document.getElementById('titlePersonal');
      const titleCompany = document.getElementById('titleCompany');

      if (isPersonal) {
        btnPersonal.className = 'flex items-start gap-3 p-3.5 rounded-lg text-left transition bg-white border-2 border-[#04786B] shadow-sm';
        iconPersonal.className = 'w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0 mt-0.5';
        titlePersonal.className = 'text-xs font-bold text-[#04786B]';

        btnCompany.className = 'flex items-start gap-3 p-3.5 rounded-lg text-left transition bg-transparent border-2 border-transparent hover:bg-white/60';
        iconCompany.className = 'w-8 h-8 rounded-lg bg-white text-slate-600 flex items-center justify-center shrink-0 mt-0.5 border border-slate-200/60';
        titleCompany.className = 'text-xs font-bold text-slate-800';
      } else {
        btnCompany.className = 'flex items-start gap-3 p-3.5 rounded-lg text-left transition bg-white border-2 border-[#04786B] shadow-sm';
        iconCompany.className = 'w-8 h-8 rounded-lg bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0 mt-0.5';
        titleCompany.className = 'text-xs font-bold text-[#04786B]';

        btnPersonal.className = 'flex items-start gap-3 p-3.5 rounded-lg text-left transition bg-transparent border-2 border-transparent hover:bg-white/60';
        iconPersonal.className = 'w-8 h-8 rounded-lg bg-white text-slate-600 flex items-center justify-center shrink-0 mt-0.5 border border-slate-200/60';
        titlePersonal.className = 'text-xs font-bold text-slate-800';
      }

      document.getElementById('portalBadgeText').textContent = isPersonal ? 'Portal Registrasi Akun' : 'Portal Registrasi Perusahaan';
      document.getElementById('pageTitle').textContent = isPersonal ? 'Daftar Akun PNJ Prime' : 'Daftar Akun Perusahaan';
      document.getElementById('pageSubtitle').textContent = isPersonal
        ? 'Lengkapi data identitas dan verifikasi dokumen (KYC) untuk mulai mengakses pelatihan, sertifikasi vokasi, dan layanan riset Politeknik Negeri Jakarta.'
        : 'Lengkapi data identitas penanggung jawab dan legalitas badan usaha (KYC) untuk mulai mengakses layanan riset, pengujian laboratorium, dan pengadaan Politeknik Negeri Jakarta.';

      document.getElementById('sec1Title').textContent = isPersonal ? '1. Informasi Akun Utama' : '1. Informasi Penanggung Jawab (PIC)';
      document.getElementById('lblFullName').innerHTML = isPersonal
        ? 'Nama Lengkap (Sesuai KTP) <span class="text-rose-500">*</span>'
        : 'Nama Lengkap PIC (Sesuai KTP) <span class="text-rose-500">*</span>';
      document.getElementById('inpFullName').placeholder = isPersonal ? 'misal: Budi Santoso, S.T.' : 'misal: Ir. Bambang Wicaksono, M.M';

      document.getElementById('lblEmail').innerHTML = isPersonal
        ? 'Alamat Email Aktif <span class="text-rose-500">*</span>'
        : 'Alamat Email Resmi Perusahaan <span class="text-rose-500">*</span>';
      document.getElementById('inpEmail').placeholder = isPersonal ? 'nama@domain.com atau corporate' : 'nama@perusahaan.co.id';

      document.getElementById('personalSection').classList.toggle('hidden', !isPersonal);
      document.getElementById('companySection').classList.toggle('hidden', isPersonal);

      document.getElementById('agreementText').innerHTML = isPersonal
        ? 'Saya menyetujui <a href="#" class="font-semibold text-[#04786B] underline">Syarat & Ketentuan</a> serta Kebijakan Privasi PNJ Prime.'
        : 'Saya menyatakan dengan sesungguhnya bahwa data perusahaan dan dokumen legalitas yang dilampirkan adalah benar dan sah sesuai ketentuan PNJ Prime.';

      document.getElementById('submitBtnText').textContent = isPersonal ? 'Daftar Sekarang' : 'Daftar Akun Perusahaan';
      document.getElementById('securityFooterText').innerHTML = isPersonal
        ? 'Tersertifikasi SSL • Keamanan Data PNJ Terjamin'
        : 'Tersertifikasi SSL • Keamanan Data PNJ Terjamin • Standar Kepatuhan BLU';
    }

    // Pertahankan tab aktif jika validasi Laravel gagal (old input)
    document.addEventListener('DOMContentLoaded', () => {
      const initialType = document.getElementById('tipeAkun').value;
      if (initialType === 'perusahaan') switchAccountType('perusahaan');
    });
  </script>
</body>
</html>