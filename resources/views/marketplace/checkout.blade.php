@extends('layouts.app')

@section('title', 'Checkout & Pembayaran - PNJ Prime')

@section('content')
@php
  $fmt = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
  $isPerusahaan = ($user->jenis_akun ?? null) === 'perusahaan' || ! empty($user->nama_perusahaan);
  $rekeningUtama = $rekeningBluList->first();
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 space-y-6">

  <!-- Breadcrumb & Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
      <nav class="flex items-center gap-1.5 text-[11px] text-slate-400 mb-1">
        <a href="{{ url('/beranda') }}" class="hover:text-[#04786B]">Beranda</a>
        <span>&gt;</span>
        @if ($mode === 'keranjang')
          <a href="{{ route('keranjang.index') }}" class="hover:text-[#04786B]">Keranjang</a>
          <span>&gt;</span>
        @endif
        <span class="text-slate-600 font-semibold">Checkout</span>
      </nav>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Checkout & Pembayaran</h1>
      <p class="text-xs text-slate-500 mt-1">
        Selesaikan transaksi pemesanan produk inovasi riset dan layanan pengujian resmi Politeknik Negeri Jakarta.
      </p>
    </div>

    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#04786B] text-white text-xs font-semibold self-start sm:self-auto shadow-2xs">
      <i data-lucide="{{ $mode === 'keranjang' ? 'shopping-cart' : 'zap' }}" class="w-3.5 h-3.5"></i>
      {{ $mode === 'keranjang' ? 'Checkout dari Keranjang' : 'Beli Langsung' }}
    </span>
  </div>

  @if ($errors->any())
    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
      @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
      @endforeach
    </div>
  @endif

  <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data"
        class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    @csrf
    <input type="hidden" name="mode" value="{{ $mode }}">
    @if ($mode === 'langsung')
      <input type="hidden" name="inovasi_id" value="{{ $lines->first()['inovasi']->id }}">
      <input type="hidden" name="kuantitas" value="{{ $lines->first()['kuantitas'] }}">
    @else
      @foreach ($lines as $line)
        <input type="hidden" name="pilih[]" value="{{ $line['keranjang_id'] }}">
      @endforeach
    @endif

    <!-- KIRI: Ringkasan Pesanan & Rincian Biaya -->
    <div class="lg:col-span-7 space-y-5">

      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
          <div class="flex items-center gap-2.5">
            <h2 class="text-base font-bold text-slate-900">Ringkasan Pesanan</h2>
            <span class="px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B] text-[11px] font-bold">
              {{ $lines->count() }} Item
            </span>
          </div>
          @if ($mode === 'keranjang')
            <a href="{{ route('keranjang.index') }}" class="text-[11px] font-semibold text-[#04786B] hover:underline">Ubah keranjang</a>
          @endif
        </div>

        <div class="space-y-3">
          @foreach ($lines as $line)
            @php
              $inv    = $line['inovasi'];
              $isJasa = $inv->tipe_item === 'jasa';
              $img    = $inv->url_foto_prototipe ?: ($isJasa
                          ? 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=240&q=80'
                          : 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=240&q=80');
            @endphp
            <div class="flex items-start gap-4 p-3.5 rounded-xl bg-[#FCF9F6] border border-[#F2E5DA]">
              <img src="{{ $img }}" alt="{{ $inv->judul }}" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-slate-200" />
              <div class="flex-1 min-w-0">
                <div class="text-[10px] font-bold uppercase tracking-wide {{ $isJasa ? 'text-[#8C5828]' : 'text-[#04786B]' }}">
                  {{ $isJasa ? 'Jasa Layanan Uji' : 'Inovasi Riset Terapan' }}
                  @if (! $isJasa && $inv->isPreOrder())
                    • Pre-Order{{ $inv->estimasi_preorder ? ' ' . $inv->estimasi_preorder : '' }}
                  @endif
                </div>
                <h3 class="text-xs sm:text-sm font-bold text-slate-900 mt-0.5">{{ $inv->judul }}</h3>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                  <span class="px-2 py-0.5 rounded bg-white border border-slate-200 text-[10px] font-semibold text-slate-600">
                    Qty: {{ $line['kuantitas'] }} {{ $inv->satuan ?: ($isJasa ? 'Sesi' : 'Unit') }}
                  </span>
                  <span class="text-[10px] text-slate-400">@ {{ $fmt($line['harga']) }}</span>
                  @if ($isJasa)
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-[#E6F4F1] text-[#04786B] text-[10px] font-semibold">
                      <i data-lucide="calendar" class="w-3 h-3"></i> Jadwal diatur RTPU
                    </span>
                  @endif
                </div>
              </div>
              <div class="text-right shrink-0">
                <div class="text-xs sm:text-sm font-extrabold text-slate-900">{{ $fmt($line['subtotal']) }}</div>
              </div>
            </div>
          @endforeach
        </div>
      </section>

      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
        <div class="flex items-center gap-2">
          <span class="w-1 h-4 rounded-full bg-[#04786B]"></span>
          <h2 class="text-sm font-bold text-slate-900">Rincian Biaya Transaksi</h2>
        </div>

        <div class="space-y-2.5 text-xs">
          <div class="flex items-center justify-between text-slate-600">
            <span>Subtotal Produk & Jasa Layanan</span>
            <span class="font-semibold text-slate-900">{{ $fmt($subtotal) }}</span>
          </div>
          <div class="flex items-center justify-between text-slate-600">
            <span>Biaya Layanan Administrasi BLU PNJ</span>
            <span class="font-semibold text-slate-900">{{ $fmt($biayaAdmin) }}</span>
          </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-4">
          <div>
            <div class="text-[11px] font-bold text-slate-700 uppercase tracking-wide">Total Pembayaran Ditransfer</div>
            <div class="text-[11px] text-slate-400">Nominal tepat hingga digit terakhir</div>
          </div>
          <div class="text-xl sm:text-2xl font-extrabold text-[#04786B]">{{ $fmt($totalHarga) }}</div>
        </div>
      </section>

      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-2">
        <label for="catatan_pembeli" class="block text-[11px] font-semibold text-slate-700">Catatan untuk RTPU (opsional)</label>
        <textarea id="catatan_pembeli" name="catatan_pembeli" rows="3" maxlength="1000"
                  placeholder="Contoh: preferensi jadwal pengujian, alamat pengiriman khusus, No. PO perusahaan..."
                  class="w-full px-3 py-2 text-xs bg-[#FAF6F2] border border-[#EFE0D3] rounded-xl focus:bg-white focus:outline-none focus:border-[#04786B]">{{ old('catatan_pembeli') }}</textarea>
      </section>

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

    <!-- KANAN: Detail Penagihan & Pembayaran -->
    <div class="lg:col-span-5 space-y-5">

      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <i data-lucide="user-check" class="w-4 h-4 text-[#04786B]"></i>
            <h2 class="text-sm font-bold text-slate-900">Detail Penagihan</h2>
          </div>
          <span class="px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-semibold">Dari Akun Anda</span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
          <div class="p-3 rounded-xl bg-[#FAF6F2] border border-[#EFE0D3]">
            <dt class="text-[10px] font-semibold text-slate-500">Nama Pemesan</dt>
            <dd class="font-bold text-slate-900 mt-0.5">{{ $user->nama_lengkap ?: $user->name }}</dd>
          </div>
          <div class="p-3 rounded-xl bg-[#FAF6F2] border border-[#EFE0D3]">
            <dt class="text-[10px] font-semibold text-slate-500">Email</dt>
            <dd class="font-bold text-slate-900 mt-0.5 break-all">{{ $user->email }}</dd>
          </div>
          <div class="p-3 rounded-xl bg-[#FAF6F2] border border-[#EFE0D3]">
            <dt class="text-[10px] font-semibold text-slate-500">No. Telepon</dt>
            <dd class="font-bold text-slate-900 mt-0.5">{{ $user->nomor_telepon ?: '-' }}</dd>
          </div>
          <div class="p-3 rounded-xl bg-[#FAF6F2] border border-[#EFE0D3]">
            <dt class="text-[10px] font-semibold text-slate-500">Alamat</dt>
            <dd class="font-bold text-slate-900 mt-0.5">{{ $user->alamat ?: '-' }}</dd>
          </div>
          @if ($isPerusahaan)
            <div class="sm:col-span-2 p-3 rounded-xl bg-[#FDF7F2] border border-[#F0DFD1]">
              <dt class="text-[10px] font-semibold text-slate-500">Invoice atas nama perusahaan</dt>
              <dd class="font-bold text-slate-900 mt-0.5">{{ $user->nama_perusahaan }}</dd>
              @if ($user->npwp)
                <dd class="text-[10px] text-slate-500 mt-0.5 font-mono">NPWP: {{ $user->npwp }}</dd>
              @endif
            </div>
          @endif
        </dl>
      </section>

      <section class="bg-white rounded-2xl p-5 sm:p-6 border border-[#F0E2D6] shadow-2xs space-y-4">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2">
            <i data-lucide="credit-card" class="w-4 h-4 text-[#04786B]"></i>
            <h2 class="text-sm font-bold text-slate-900">Instruksi Pembayaran</h2>
          </div>
          <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full">Batas transfer 1×24 jam</span>
        </div>

        @if ($rekeningBluList->isEmpty())
          <p class="text-xs text-rose-600">Belum ada rekening BLU aktif. Hubungi RTPU.</p>
        @else
          <div class="space-y-2">
            @foreach ($rekeningBluList as $rek)
              <label class="block cursor-pointer rounded-xl bg-[#FAF6F2] border border-[#EFE0D3] has-[:checked]:border-[#04786B] has-[:checked]:bg-[#F2FAF7] p-3.5 transition">
                <div class="flex items-start gap-3">
                  <input type="radio" name="rekening_blu_id" value="{{ $rek->id }}" {{ $loop->first ? 'checked' : '' }}
                         class="mt-1 w-4 h-4 text-[#04786B] focus:ring-[#04786B]" />
                  <div class="flex-1 min-w-0">
                    <div class="text-xs font-bold text-slate-800 inline-flex items-center gap-1.5">
                      <i data-lucide="landmark" class="w-3.5 h-3.5 text-[#04786B]"></i> {{ $rek->nama_bank }}
                    </div>
                    <div class="text-[11px] text-slate-500">{{ $rek->nama_rekening }}</div>
                    <div class="mt-1 flex items-center justify-between gap-2">
                      <span class="text-sm font-extrabold tracking-wider text-slate-900 font-mono">{{ $rek->nomor_rekening }}</span>
                      <button type="button" onclick="copyText('{{ $rek->nomor_rekening }}', this)"
                              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#04786B] hover:bg-[#036257] text-white text-[10px] font-semibold transition">
                        <i data-lucide="copy" class="w-3 h-3"></i><span>Salin</span>
                      </button>
                    </div>
                  </div>
                </div>
              </label>
            @endforeach
          </div>
        @endif

        <div>
          <label class="block text-[11px] font-semibold text-slate-700 mb-1.5">
            Unggah Bukti Transfer <span class="text-slate-400 font-normal">(opsional, bisa diunggah nanti di Riwayat Pesanan)</span>
          </label>
          <label class="cursor-pointer rounded-xl border border-dashed border-[#DFC7B6] bg-[#FDF8F3] hover:bg-[#FAF0E6] p-5 flex flex-col items-center justify-center text-center transition">
            <div class="w-9 h-9 rounded-full bg-[#E6F4F1] text-[#04786B] flex items-center justify-center mb-2">
              <i data-lucide="upload-cloud" class="w-4 h-4"></i>
            </div>
            <span class="text-xs font-semibold text-slate-800">Klik untuk memilih file bukti transfer</span>
            <span id="buktiTransferLabel" class="text-[10px] text-slate-400 mt-1">Format JPG, PNG, atau PDF (Maksimal 5MB)</span>
            <input type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf" class="hidden" onchange="updateTransferFile(this)" />
          </label>
        </div>

        <button type="submit"
                class="w-full bg-[#04786B] hover:bg-[#036257] text-white font-bold text-sm py-3.5 px-5 rounded-xl flex items-center justify-center gap-2 shadow-sm transition">
          <span>Buat Pesanan • {{ $fmt($totalHarga) }}</span>
          <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>

        <p class="text-[10px] text-slate-400 text-center leading-relaxed">
          Pesanan tersimpan dengan status <strong>Menunggu Pembayaran</strong>. Verifikasi dilakukan Bagian Keuangan BLU PNJ dalam 1×24 jam kerja setelah bukti terunggah.
        </p>
      </section>
    </div>
  </form>

  <!-- Trust Badges -->
  <section class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
    <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] flex items-start gap-3">
      <div class="w-9 h-9 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
        <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
      </div>
      <div>
        <h3 class="text-xs font-bold text-slate-900">Faktur Pajak Otomatis</h3>
        <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">Data NPWP perusahaan divalidasi untuk pencatatan e-Faktur.</p>
      </div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] flex items-start gap-3">
      <div class="w-9 h-9 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
        <i data-lucide="award" class="w-4 h-4"></i>
      </div>
      <div>
        <h3 class="text-xs font-bold text-slate-900">Sertifikasi & BAST</h3>
        <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">Pengesahan dokumen resmi oleh pimpinan laboratorium dan unit BLU PNJ.</p>
      </div>
    </div>
    <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] flex items-start gap-3">
      <div class="w-9 h-9 rounded-xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center shrink-0">
        <i data-lucide="calendar-clock" class="w-4 h-4"></i>
      </div>
      <div>
        <h3 class="text-xs font-bold text-slate-900">Penjadwalan Fleksibel</h3>
        <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">Jadwal pengujian lab dikoordinasikan tim teknis setelah validasi bayar.</p>
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script>
  function copyText(text, btn) {
    navigator.clipboard.writeText(text);
    const original = btn.innerHTML;
    btn.innerHTML = '<i data-lucide="check" class="w-3 h-3"></i><span>Tersalin</span>';
    lucide.createIcons();
    setTimeout(() => { btn.innerHTML = original; lucide.createIcons(); }, 2000);
  }

  function updateTransferFile(input) {
    const label = document.getElementById('buktiTransferLabel');
    if (input.files && input.files.length > 0) {
      label.textContent = 'File dipilih: ' + input.files[0].name;
      label.classList.remove('text-slate-400');
      label.classList.add('text-[#04786B]', 'font-semibold');
    }
  }
</script>
@endpush
