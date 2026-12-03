@extends('layouts.app')

@section('title', 'Keranjang dan Checkout - PNJ Prime')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 space-y-6">

  <!-- Top Breadcrumb & Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
      <nav class="flex items-center gap-1.5 text-[11px] text-slate-400 mb-1">
        <a href="{{ url('/beranda') }}" class="hover:text-[#04786B]">Beranda</a>
        <span>></span>
        <span class="text-slate-600 font-semibold">Keranjang & Checkout</span>
      </nav>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Keranjang Belanja & Pembayaran</h1>
      <p class="text-xs text-slate-500 mt-1">
        Selesaikan transaksi pemesanan produk inovasi riset dan layanan pengujian resmi Politeknik Negeri Jakarta.
      </p>
    </div>

    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#04786B] text-white text-xs font-semibold self-start sm:self-auto shadow-2xs">
      <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
      Status Sesi: Pemesanan Aktif
    </span>
  </div>

  <!-- MAIN 2-COLUMN CHECKOUT GRID -->
  <form onsubmit="handleCheckout(event)" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- LEFT COLUMN: RINGKASAN PESANAN & RINCIAN BIAYA (7 Cols) -->
    <div class="lg:col-span-7 space-y-5">

      <!-- Ringkasan Pesanan -->
      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
          <div class="flex items-center gap-2.5">
            <h2 class="text-base font-bold text-slate-900">Ringkasan Pesanan</h2>
            <span id="itemCountBadge" class="px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B] text-[11px] font-bold">
              2 Item Terpilih
            </span>
          </div>
          <span class="text-[11px] font-mono text-slate-400">ID Pesanan: #PNJ-INV-2026-0891</span>
        </div>

        <div id="checkoutItemsList" class="space-y-3">
          <!-- Item 1 -->
          <div data-price="8500000" class="checkout-item flex items-start gap-4 p-3.5 rounded-xl bg-[#FCF9F6] border border-[#F2E5DA]">
            <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=240&q=80"
                 alt="Sistem IoT Monitoring" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-slate-200" />
            <div class="flex-1 min-w-0">
              <div class="text-[10px] font-bold text-[#04786B] uppercase tracking-wide">
                Inovasi Riset Terapan • Lab Mesin Presisi
              </div>
              <h3 class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">
                Sistem IoT Monitoring Getaran Mesin CNC
              </h3>
              <p class="text-[11px] text-slate-500 mt-0.5">
                Unit Hardware + Lisensi Dashboard Cloud 1 Tahun
              </p>
              <div class="mt-2 flex items-center gap-2">
                <span class="px-2 py-0.5 rounded bg-white border border-slate-200 text-[10px] font-semibold text-slate-600">
                  Qty: 1 Unit
                </span>
              </div>
            </div>
            <div class="text-right shrink-0">
              <div class="text-xs sm:text-sm font-extrabold text-slate-900">Rp 8.500.000</div>
              <button type="button" onclick="removeCheckoutItem(this)" class="mt-2 text-slate-400 hover:text-rose-500 transition" title="Hapus item">
                <i data-lucide="trash-2" class="w-3.5 h-3.5 ml-auto"></i>
              </button>
            </div>
          </div>

          <!-- Item 2 -->
          <div data-price="4500000" class="checkout-item flex items-start gap-4 p-3.5 rounded-xl bg-[#FCF9F6] border border-[#F2E5DA]">
            <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=240&q=80"
                 alt="Pengujian Tingkat Kebisingan" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-slate-200" />
            <div class="flex-1 min-w-0">
              <div class="text-[10px] font-bold text-[#8C5828] uppercase tracking-wide">
                Jasa Layanan Uji • Lab Akustik & Getaran
              </div>
              <h3 class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">
                Pengujian Tingkat Kebisingan & Insulasi Ruang
              </h3>
              <p class="text-[11px] text-slate-500 mt-0.5">
                Standar Uji ISO 16283 • Laporan Terakreditasi Resmi
              </p>
              <div class="mt-2">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#E6F4F1] text-[#04786B] text-[10px] font-semibold">
                  <i data-lucide="calendar" class="w-3 h-3"></i>
                  1 Sesi Terjadwal
                </span>
              </div>
            </div>
            <div class="text-right shrink-0">
              <div class="text-xs sm:text-sm font-extrabold text-slate-900">Rp 4.500.000</div>
              <button type="button" onclick="removeCheckoutItem(this)" class="mt-2 text-slate-400 hover:text-rose-500 transition" title="Hapus item">
                <i data-lucide="trash-2" class="w-3.5 h-3.5 ml-auto"></i>
              </button>
            </div>
          </div>
        </div>
      </section>

      <!-- Rincian Biaya Transaksi -->
      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
        <div class="flex items-center gap-2">
          <span class="w-1 h-4 rounded-full bg-[#04786B]"></span>
          <h2 class="text-sm font-bold text-slate-900">Rincian Biaya Transaksi</h2>
        </div>

        <div class="space-y-2.5 text-xs">
          <div class="flex items-center justify-between text-slate-600">
            <span>Subtotal Produk & Jasa Layanan</span>
            <span id="subtotalText" class="font-semibold text-slate-900">Rp 13.000.000</span>
          </div>
          <div class="flex items-center justify-between text-slate-600">
            <span class="inline-flex items-center gap-1">
              Biaya Layanan Administrasi BLU PNJ
              <i data-lucide="info" class="w-3.5 h-3.5 text-slate-400"></i>
            </span>
            <span class="font-semibold text-[#04786B]">Gratis (Rp 0)</span>
          </div>
          <div class="flex items-center justify-between text-slate-600">
            <span>PPN 11% (Faktur Pajak Resmi)</span>
            <span id="ppnText" class="font-semibold text-slate-900">Rp 1.430.000</span>
          </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-4">
          <div>
            <div class="text-[11px] font-bold text-slate-700 uppercase tracking-wide">Total Pembayaran Ditransfer</div>
            <div class="text-[11px] text-slate-400">Nominal tepat hingga digit terakhir</div>
          </div>
          <div id="grandTotalText" class="text-xl sm:text-2xl font-extrabold text-[#04786B]">Rp 14.430.000</div>
        </div>
      </section>

      <!-- Garansi Akuntabilitas BLU -->
      <div class="rounded-2xl bg-[#EEF8F5] border border-[#CDE7DF] p-4 sm:p-5 flex items-start gap-3.5">
        <div class="w-9 h-9 rounded-xl bg-white text-[#04786B] flex items-center justify-center shrink-0 shadow-2xs">
          <i data-lucide="shield-check" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-xs font-bold text-[#04786B]">Garansi Akuntabilitas Instansi Pemerintah (BLU)</h3>
          <p class="text-[11px] text-slate-600 mt-1 leading-relaxed">
            Termasuk Dokumen Berita Acara Serah Terima (BAST), Sertifikat Kalibrasi Terakreditasi, dan Faktur Pajak Resmi PNJ BLU.
          </p>
        </div>
      </div>

    </div>

    <!-- RIGHT COLUMN: DETAIL PENAGIHAN & INSTRUKSI PEMBAYARAN (5 Cols) -->
    <div class="lg:col-span-5 space-y-5">

      <!-- Detail Penagihan -->
      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <i data-lucide="user-check" class="w-4 h-4 text-[#04786B]"></i>
            <h2 class="text-sm font-bold text-slate-900">Detail Penagihan</h2>
          </div>
          <span class="px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-semibold">
            Data Terverifikasi
          </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-[11px] font-semibold text-slate-700 mb-1">
              Nama Lengkap / Pemesan <span class="text-rose-500">*</span>
            </label>
            <input type="text" required value="{{ Auth::user()->name ?? 'Budi Santoso' }}"
                   class="w-full px-3 py-2 text-xs bg-[#FAF6F2] border border-[#EFE0D3] rounded-xl focus:bg-white focus:outline-none focus:border-[#04786B]" />
          </div>

          <div>
            <label class="block text-[11px] font-semibold text-slate-700 mb-1">
              Alamat Email <span class="text-rose-500">*</span>
            </label>
            <input type="email" required value="{{ Auth::user()->email ?? 'budi.santoso@mitra-industri.co.id' }}"
                   class="w-full px-3 py-2 text-xs bg-[#FAF6F2] border border-[#EFE0D3] rounded-xl focus:bg-white focus:outline-none focus:border-[#04786B]" />
          </div>
        </div>

        <div>
          <label class="block text-[11px] font-semibold text-slate-700 mb-1">
            Nomor WhatsApp / Telepon <span class="text-rose-500">*</span>
          </label>
          <input type="text" required value="081234567890"
                 class="w-full px-3 py-2 text-xs bg-[#FAF6F2] border border-[#EFE0D3] rounded-xl focus:bg-white focus:outline-none focus:border-[#04786B]" />
        </div>

        <div>
          <label class="block text-[11px] font-semibold text-slate-700 mb-1">
            Alamat Pengiriman / Domisili <span class="text-rose-500">*</span>
          </label>
          <input type="text" required value="Kawasan Industri Pulogadung Kav. 14, Jakarta Timur"
                 class="w-full px-3 py-2 text-xs bg-[#FAF6F2] border border-[#EFE0D3] rounded-xl focus:bg-white focus:outline-none focus:border-[#04786B]" />
        </div>

        <!-- Corporate Invoice Toggle -->
        <div class="p-3.5 rounded-xl bg-[#FDF7F2] border border-[#F0DFD1] space-y-3">
          <label class="flex items-start gap-2.5 cursor-pointer select-none">
            <input type="checkbox" id="useCorporateInvoice" checked onchange="toggleCorporateFields(this.checked)"
                   class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#04786B] focus:ring-[#04786B]" />
            <div>
              <div class="text-xs font-bold text-slate-800">Gunakan Data Perusahaan / Institusi untuk Invoice Resmi</div>
              <div class="text-[10px] text-slate-500 mt-0.5">
                Aktifkan untuk penerbitan e-Faktur Pajak, Sertifikat Kalibrasi, dan BAST atas nama instansi.
              </div>
            </div>
          </label>

          <div id="corporateInvoiceFields" class="space-y-3 pt-1">
            <div>
              <label class="block text-[11px] font-semibold text-slate-700 mb-1">Nama Perusahaan / Instansi</label>
              <input type="text" value="PT Rekayasa Presisi Nusantara"
                     class="w-full px-3 py-2 text-xs bg-white border border-[#E7D5C7] rounded-xl focus:outline-none focus:border-[#04786B]" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div>
                <label class="block text-[11px] font-semibold text-slate-700 mb-1">NPWP Perusahaan (16 Digit)</label>
                <input type="text" value="01.234.567.8-012.000"
                       class="w-full px-3 py-2 text-xs bg-white border border-[#E7D5C7] rounded-xl focus:outline-none focus:border-[#04786B]" />
              </div>
              <div>
                <label class="block text-[11px] font-semibold text-slate-700 mb-1">No. Purchase Order (PO) / Surat Tugas</label>
                <input type="text" value="PO/2026/RPN-042"
                       class="w-full px-3 py-2 text-xs bg-white border border-[#E7D5C7] rounded-xl focus:outline-none focus:border-[#04786B]" />
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Instruksi Pembayaran -->
      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <i data-lucide="credit-card" class="w-4 h-4 text-[#04786B]"></i>
            <h2 class="text-sm font-bold text-slate-900">Instruksi Pembayaran</h2>
          </div>
          <span class="px-2.5 py-0.5 rounded-full bg-[#04786B] text-white text-[10px] font-semibold">
            Rekening Resmi BLU
          </span>
        </div>

        <div class="flex items-center justify-between text-xs">
          <span class="font-bold text-slate-800 inline-flex items-center gap-1.5">
            <i data-lucide="landmark" class="w-4 h-4 text-[#04786B]"></i>
            Transfer Bank Mandiri
          </span>
          <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full">
            Batas Transfer: 23 jam 59 menit
          </span>
        </div>

        <!-- Bank Account Box -->
        <div class="rounded-xl bg-[#FAF6F2] border border-[#EFE0D3] p-4 space-y-2.5">
          <div class="flex items-center justify-between text-[11px]">
            <span class="text-slate-500">Nama Pemilik</span>
            <span class="font-bold text-slate-800">Rekening Penerimaan BPO PNJ BLU</span>
          </div>
          <div class="flex items-center justify-between gap-2 pt-2 border-t border-[#EFE0D3]">
            <span id="norekText" class="text-base sm:text-lg font-extrabold tracking-wider text-slate-900 font-mono">
              157-00-0892341-2
            </span>
            <button type="button" onclick="copyRekening(this)"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#04786B] hover:bg-[#036257] text-white text-xs font-semibold transition">
              <i data-lucide="copy" class="w-3.5 h-3.5"></i>
              <span>Salin</span>
            </button>
          </div>
        </div>

        <!-- Upload Bukti Transfer -->
        <div>
          <label class="block text-[11px] font-semibold text-slate-700 mb-1.5">
            Unggah Bukti Transfer <span class="text-rose-500">*</span>
          </label>
          <label class="cursor-pointer rounded-xl border border-dashed border-[#DFC7B6] bg-[#FDF8F3] hover:bg-[#FAF0E6] p-5 flex flex-col items-center justify-center text-center transition">
            <div class="w-9 h-9 rounded-full bg-[#E6F4F1] text-[#04786B] flex items-center justify-center mb-2">
              <i data-lucide="upload-cloud" class="w-4 h-4"></i>
            </div>
            <span class="text-xs font-semibold text-slate-800">Tarik & lepas file bukti transfer di sini, atau klik untuk memilih</span>
            <span id="buktiTransferLabel" class="text-[10px] text-slate-400 mt-1">Format JPG, PNG, atau PDF (Maksimal 5MB)</span>
            <input type="file" accept=".jpg,.jpeg,.png,.pdf" class="hidden" onchange="updateTransferFile(this)" />
          </label>
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full bg-[#04786B] hover:bg-[#036257] text-white font-bold text-sm py-3.5 px-5 rounded-xl flex items-center justify-center gap-2 shadow-sm transition">
          <span>Bayar Sekarang</span>
          <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>

        <p class="text-[10px] text-slate-400 text-center leading-relaxed">
          Verifikasi pembayaran otomatis dan manual oleh Bagian Keuangan BLU PNJ dalam 1×24 jam kerja setelah bukti terunggah.
        </p>

        <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
          <span>Bantuan Keuangan</span>
          <a href="mailto:keuangan@pnj.ac.id" class="font-semibold text-[#04786B] hover:underline">keuangan@pnj.ac.id</a>
        </div>
      </section>

    </div>
  </form>

  <!-- Bottom 3 Trust Badges -->
  <section class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
    <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] flex items-start gap-3">
      <div class="w-9 h-9 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
        <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
      </div>
      <div>
        <h3 class="text-xs font-bold text-slate-900">Faktur Pajak Otomatis</h3>
        <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
          Data NPWP perusahaan akan divalidasi dengan e-Faktur Ditjen Pajak untuk pencatatan langsung.
        </p>
      </div>
    </div>

    <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] flex items-start gap-3">
      <div class="w-9 h-9 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
        <i data-lucide="award" class="w-4 h-4"></i>
      </div>
      <div>
        <h3 class="text-xs font-bold text-slate-900">Sertifikasi & BAST</h3>
        <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
          Pengesahan dokumen resmi oleh pimpinan laboratorium dan unit BLU Politeknik Negeri Jakarta.
        </p>
      </div>
    </div>

    <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] flex items-start gap-3">
      <div class="w-9 h-9 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
        <i data-lucide="calendar-clock" class="w-4 h-4"></i>
      </div>
      <div>
        <h3 class="text-xs font-bold text-slate-900">Penjadwalan Fleksibel</h3>
        <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">
          Koordinasikan jadwal pengujian ruang lab langsung melalui tim teknis setelah validasi bayar.
        </p>
      </div>
    </div>
  </section>

</div>
@endsection

@push('scripts')
<script>
  function formatRupiah(angka) {
    return 'Rp ' + angka.toLocaleString('id-ID');
  }

  function removeCheckoutItem(btn) {
    const item = btn.closest('.checkout-item');
    item.remove();

    const items = document.querySelectorAll('.checkout-item');
    let subtotal = 0;
    items.forEach(el => subtotal += Number(el.dataset.price || 0));

    const ppn = Math.round(subtotal * 0.11);
    const total = subtotal + ppn;

    document.getElementById('itemCountBadge').textContent = items.length + ' Item Terpilih';
    document.getElementById('subtotalText').textContent = formatRupiah(subtotal);
    document.getElementById('ppnText').textContent = formatRupiah(ppn);
    document.getElementById('grandTotalText').textContent = formatRupiah(total);

    const navBadge = document.getElementById('navCartCount');
    if (navBadge) navBadge.textContent = items.length;
  }

  function toggleCorporateFields(show) {
    document.getElementById('corporateInvoiceFields').classList.toggle('hidden', !show);
  }

  function copyRekening(btn) {
    const norek = document.getElementById('norekText').textContent.trim();
    navigator.clipboard.writeText(norek);
    const original = btn.innerHTML;
    btn.innerHTML = '<i data-lucide="check" class="w-3.5 h-3.5"></i><span>Tersalin</span>';
    lucide.createIcons();
    setTimeout(() => {
      btn.innerHTML = original;
      lucide.createIcons();
    }, 2000);
  }

  function updateTransferFile(input) {
    const label = document.getElementById('buktiTransferLabel');
    if (input.files && input.files.length > 0) {
      label.textContent = 'File dipilih: ' + input.files[0].name;
      label.classList.remove('text-slate-400');
      label.classList.add('text-[#04786B]', 'font-semibold');
    }
  }

  function handleCheckout(e) {
    e.preventDefault();
    alert('Konfirmasi pembayaran BLU PNJ berhasil disimulasikan!');
  }
</script>
@endpush