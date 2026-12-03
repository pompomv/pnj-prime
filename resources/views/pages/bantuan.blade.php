@extends('layouts.app')

@section('title', 'Pusat Bantuan dan FAQ - PNJ Prime')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 space-y-8">

  <!-- Hero Search -->
  <section class="text-center space-y-4">
    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-[#ECD8C8] text-[#04786B] text-[10px] font-bold uppercase tracking-wider">
      Pusat Bantuan & Layanan Informasi PNJ Prime
    </span>
    <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900">Apa yang bisa kami bantu?</h1>
    <p class="text-xs sm:text-sm text-slate-500 max-w-xl mx-auto leading-relaxed">
      Temukan panduan pemesanan produk inovasi, alur pengujian laboratorium, serta tata cara akses layanan riset resmi Politeknik Negeri Jakarta.
    </p>

    <!-- Search Box -->
    <div class="max-w-xl mx-auto pt-1">
      <div class="flex items-center bg-white rounded-2xl p-1.5 border border-[#E7D4C5] shadow-2xs">
        <span class="pl-3 pr-2 text-slate-400">
          <i data-lucide="search" class="w-4 h-4"></i>
        </span>
        <input type="text" id="faqSearch" onkeyup="filterFaq()"
               placeholder="Ketik kata kunci pertanyaan, topik bantuan, atau alur..."
               class="flex-1 text-xs py-2 px-1 bg-transparent focus:outline-none text-slate-800" />
        <button type="button" onclick="filterFaq()"
                class="px-4 py-2 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-bold transition shrink-0">
          Cari Bantuan
        </button>
      </div>
    </div>

    <!-- Quick Topics -->
    <div class="flex flex-wrap items-center justify-center gap-2 text-[11px] pt-1">
      <span class="text-slate-400 font-medium">Topik Populer:</span>
      <button type="button" onclick="quickFaq('Memesan')" class="px-2.5 py-1 rounded-full bg-white border border-[#EFE0D3] text-slate-600 hover:text-[#04786B] font-semibold">Cara Pemesanan</button>
      <button type="button" onclick="quickFaq('Pembayaran')" class="px-2.5 py-1 rounded-full bg-white border border-[#EFE0D3] text-slate-600 hover:text-[#04786B] font-semibold">Verifikasi Pembayaran</button>
      <button type="button" onclick="quickFaq('Laboratorium')" class="px-2.5 py-1 rounded-full bg-white border border-[#EFE0D3] text-slate-600 hover:text-[#04786B] font-semibold">Jadwal Uji Lab</button>
      <button type="button" onclick="quickFaq('Faktur')" class="px-2.5 py-1 rounded-full bg-white border border-[#EFE0D3] text-slate-600 hover:text-[#04786B] font-semibold">Faktur Pajak</button>
      <button type="button" onclick="quickFaq('BAST')" class="px-2.5 py-1 rounded-full bg-white border border-[#EFE0D3] text-slate-600 hover:text-[#04786B] font-semibold">Pengiriman & BAST</button>
    </div>
  </section>

  <!-- Buku Panduan PDF Banner -->
  <section class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-start gap-3.5">
      <div class="w-10 h-10 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
        <i data-lucide="book-open" class="w-5 h-5"></i>
      </div>
      <div>
        <h2 class="text-sm font-bold text-slate-900">Buku Panduan Pengguna Resmi</h2>
        <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
          Panduan lengkap pemesanan, pengujian laboratorium, dan administrasi BLU PNJ Prime format PDF untuk civitas akademika maupun mitra industri.
        </p>
      </div>
    </div>
    <button type="button" onclick="alert('Mengunduh Buku Panduan Pengguna PNJ Prime (PDF)...')"
            class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-bold shrink-0 transition">
      <i data-lucide="download" class="w-3.5 h-3.5"></i>
      <span>Unduh PDF Panduan Pengguna</span>
    </button>
  </section>

  <!-- FAQ Accordion -->
  <section class="space-y-4">
    <div>
      <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">Pertanyaan yang Sering Diajukan (FAQ)</h2>
      <p class="text-xs text-slate-500 mt-0.5">
        Ulasan solusi dan prosedur terstruktur untuk mendukung kelancaran pemesanan dan pemanfaatan fasilitas inovasi.
      </p>
    </div>

    @php
      $faqs = [
        [
          'q' => 'Cara Memesan Produk dan Layanan Pengujian',
          'a' => 'Masuk menggunakan akun Mitra Industri atau Personal yang telah terverifikasi KYC oleh tim UPA-RTPU. Pilih produk inovasi atau layanan pengujian di halaman Katalog Produk, klik Tambah atau Booking, lalu lanjutkan ke halaman Checkout untuk melengkapi detail penagihan.'
        ],
        [
          'q' => 'Panduan Login SSO (Single Sign-On Khusus Internal)',
          'a' => 'Dosen dan mahasiswa aktif Politeknik Negeri Jakarta dapat masuk langsung melalui halaman Login SSO menggunakan email institusi (@pnj.ac.id) tanpa perlu melakukan registrasi akun eksternal.'
        ],
        [
          'q' => 'Verifikasi Pembayaran & Penerbitan Faktur Pajak',
          'a' => 'Transfer nominal tagihan sesuai rincian invoice ke rekening resmi BLU Bank Mandiri PNJ (157-00-0892341-2), lalu unggah bukti transfer pada halaman Checkout. Bagian Keuangan BLU PNJ memverifikasi pembayaran dalam 1x24 jam kerja dan menerbitkan e-Faktur Pajak otomatis.'
        ],
        [
          'q' => 'Jadwal dan Pelaksanaan Layanan Jasa Laboratorium',
          'a' => 'Setelah pembayaran terverifikasi, Admin RTPU akan menetapkan tanggal pelaksanaan pengujian laboratorium. Anda dapat memantau jadwal dan lokasi laboratorium secara langsung di menu Dasbor Riwayat Pesanan.'
        ],
        [
          'q' => 'Pengiriman Fisik Produk Inovasi & Dokumen BAST',
          'a' => 'Produk teknologi terapan dikirimkan ke alamat instansi pemesan disertai dokumen Berita Acara Serah Terima (BAST) dan Sertifikat Kalibrasi terakreditasi KAN yang juga dapat diunduh dalam bentuk salinan digital PDF.'
        ],
      ];
    @endphp

    <div id="faqList" class="space-y-3">
      @foreach ($faqs as $index => $faq)
        <div class="faq-item bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
          <button type="button" onclick="toggleFaq(this)"
                  class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 hover:bg-[#FCF9F6] transition">
            <span class="text-xs sm:text-sm font-bold text-slate-900">{{ $faq['q'] }}</span>
            <span class="w-7 h-7 rounded-lg bg-[#FAF4EE] text-[#04786B] flex items-center justify-center shrink-0">
              <i data-lucide="chevron-down" class="faq-icon w-4 h-4 transition-transform duration-200 {{ $index === 0 ? 'rotate-180' : '' }}"></i>
            </span>
          </button>
          <div class="faq-body px-5 pb-4 text-xs text-slate-600 leading-relaxed border-t border-slate-100 pt-3 {{ $index === 0 ? '' : 'hidden' }}">
            {{ $faq['a'] }}
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <!-- Still Need Help Card -->
  <section class="bg-white rounded-2xl p-6 border border-[#F0E2D6] shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-5">
    <div class="space-y-1.5 max-w-lg">
      <span class="text-[10px] font-bold tracking-widest text-[#04786B] uppercase">Layanan Konsultasi</span>
      <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Masih butuh bantuan langsung?</h3>
      <p class="text-xs text-slate-500 leading-relaxed">
        Hubungi Tim Dukungan Layanan Mitra BLU PNJ melalui saluran resmi berikut untuk asistensi teknis, administrasi, dan kemitraan.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
      <a href="https://wa.me/62217270036" target="_blank"
         class="inline-flex items-center gap-2 bg-[#04786B] hover:bg-[#036257] text-white font-bold text-xs px-4 py-2.5 rounded-xl transition">
        <i data-lucide="message-circle" class="w-4 h-4"></i>
        <span>WhatsApp Resmi</span>
      </a>
      <a href="mailto:halo@prime.pnj.ac.id"
         class="inline-flex items-center gap-2 bg-white hover:bg-[#FAF6F2] text-slate-800 border border-[#E7D4C5] font-semibold text-xs px-4 py-2.5 rounded-xl transition">
        <i data-lucide="mail" class="w-4 h-4 text-[#04786B]"></i>
        <span>halo@prime.pnj.ac.id</span>
      </a>
    </div>
  </section>

</div>
@endsection

@push('scripts')
<script>
  function toggleFaq(btn) {
    const item = btn.closest('.faq-item');
    const body = item.querySelector('.faq-body');
    const icon = item.querySelector('.faq-icon');
    body.classList.toggle('hidden');
    icon.classList.toggle('rotate-180');
  }

  function filterFaq() {
    const q = document.getElementById('faqSearch').value.toLowerCase();
    document.querySelectorAll('.faq-item').forEach(item => {
      const match = item.textContent.toLowerCase().includes(q);
      item.style.display = match ? '' : 'none';
    });
  }

  function quickFaq(keyword) {
    document.getElementById('faqSearch').value = keyword;
    filterFaq();
  }
</script>
@endpush