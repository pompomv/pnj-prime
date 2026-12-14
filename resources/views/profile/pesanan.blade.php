@extends('layouts.app')

@section('title', 'Dasbor Profil dan Riwayat Pesanan - PNJ Prime')

@section('content')
@php
  $fmt = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
  $initials = $user
    ? collect(explode(' ', trim($user->name)))->filter()->take(2)->map(fn ($w) => strtoupper(substr($w, 0, 1)))->implode('')
    : 'PN';
  $roleLabels = [
    'dosen'     => 'Dosen PNJ',
    'mahasiswa' => 'Mahasiswa PNJ',
    'p3m'       => 'Admin Jurusan / P3M',
    'rtpu'      => 'Admin RTPU',
    'pimpinan'  => 'Pimpinan PNJ',
    'eksternal' => ($user?->jenis_akun === 'perusahaan') ? 'Mitra Perusahaan' : 'Pengguna Eksternal',
  ];
  $jasaAktifCount = $transaksiList->flatMap->items->filter(fn ($it) => $it->tipe_item === 'jasa')->count();
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 space-y-6">

  <!-- Top Breadcrumb & Status -->
  <div class="flex flex-wrap items-center justify-between gap-3">
    <nav class="flex items-center gap-1.5 text-[11px] text-slate-400">
      <a href="{{ url('/beranda') }}" class="hover:text-[#04786B]">Beranda</a>
      <span>&gt;</span>
      <a href="{{ route('dashboard') }}" class="hover:text-[#04786B]">Dasbor</a>
      <span>&gt;</span>
      <span class="text-slate-700 font-semibold">Riwayat Pesanan</span>
    </nav>

    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-[#E7D4C5] text-[11px] font-semibold text-slate-700">
      <span class="w-2 h-2 rounded-full {{ $user?->is_active ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
      {{ $user?->is_active ? 'Akun Terverifikasi BLU' : 'Menunggu Verifikasi' }}
    </span>
  </div>

  @if ($errors->any())
    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
      @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
      @endforeach
    </div>
  @endif

  <!-- 2-COLUMN DASHBOARD GRID -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- LEFT SIDEBAR (3 Cols) -->
    <aside class="lg:col-span-3 space-y-4">

      <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6] shadow-2xs text-center space-y-3">
        <div class="relative w-16 h-16 mx-auto">
          <div class="w-16 h-16 rounded-full bg-[#04786B] text-white text-lg font-extrabold flex items-center justify-center shadow-xs">
            {{ $initials ?: 'PN' }}
          </div>
          <span class="absolute bottom-0 right-0 w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center ring-2 ring-white">
            <i data-lucide="check" class="w-3 h-3"></i>
          </span>
        </div>

        <div>
          <h2 class="text-sm font-extrabold text-slate-900">{{ $user->nama_lengkap ?: $user->name }}</h2>
          <p class="text-[11px] text-slate-500 mt-0.5">
            {{ $user->nama_perusahaan ?: ($roleLabels[$user->role] ?? ucfirst($user->role)) }}
          </p>
        </div>

        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-bold">
          <i data-lucide="shield-check" class="w-3 h-3"></i>
          {{ $roleLabels[$user->role] ?? 'Pengguna Terdaftar' }}
        </span>

        <div class="pt-3 border-t border-slate-100 text-left space-y-1.5 text-[11px]">
          <div class="flex justify-between gap-2">
            <span class="text-slate-400">Email</span>
            <span class="font-semibold text-slate-700 truncate max-w-[150px]">{{ $user->email }}</span>
          </div>
          @if ($user->npwp)
            <div class="flex justify-between gap-2">
              <span class="text-slate-400">NPWP</span>
              <span class="font-mono font-semibold text-slate-700">{{ $user->npwp }}</span>
            </div>
          @endif
          @if ($user->nim_nip)
            <div class="flex justify-between gap-2">
              <span class="text-slate-400">NIM/NIP</span>
              <span class="font-mono font-semibold text-slate-700">{{ $user->nim_nip }}</span>
            </div>
          @endif
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="bg-white rounded-2xl p-2.5 border border-[#F0E2D6] shadow-2xs space-y-1 text-xs font-semibold">
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-[#FAF4EE] hover:text-[#04786B] transition">
          <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
          <span>Dasbor Akun</span>
        </a>

        <a href="{{ route('pesanan.index') }}"
           class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-[#E6F4F1] text-[#04786B] font-bold">
          <span class="flex items-center gap-2.5">
            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
            <span>Pesanan Saya</span>
          </span>
          <span class="px-2 py-0.5 rounded-full bg-[#04786B] text-white text-[10px]">{{ $transaksiList->count() }}</span>
        </a>

        <a href="{{ route('keranjang.index') }}"
           class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-[#FAF4EE] hover:text-[#04786B] transition">
          <i data-lucide="shopping-cart" class="w-4 h-4"></i>
          <span>Keranjang Belanja</span>
        </a>

        <a href="{{ url('/katalog?kategori=lab') }}"
           class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-[#FAF4EE] hover:text-[#04786B] transition">
          <span class="flex items-center gap-2.5">
            <i data-lucide="flask-conical" class="w-4 h-4"></i>
            <span>Layanan Lab &amp; Kalibrasi</span>
          </span>
          @if ($jasaAktifCount > 0)
            <span class="px-2 py-0.5 rounded-full bg-[#FBECE0] text-[#8C5828] text-[10px] font-bold">{{ $jasaAktifCount }} Item</span>
          @endif
        </a>
      </nav>

    </aside>

    <!-- MAIN CONTENT (9 Cols) -->
    <div class="lg:col-span-9 space-y-5">

      <section class="bg-white rounded-2xl border border-[#F0E2D6] shadow-2xs overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Riwayat Pesanan Saya</h1>
            <p class="text-xs text-slate-500 mt-1">
              Pantau status transaksi produk inovasi, jadwal pengujian laboratorium, serta unggah bukti pembayaran BLU.
            </p>
          </div>
          <a href="{{ url('/katalog') }}"
             class="inline-flex items-center gap-1.5 bg-[#04786B] hover:bg-[#036257] text-white font-semibold text-xs px-4 py-2.5 rounded-xl shadow-2xs transition shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Buat Pesanan Baru</span>
          </a>
        </div>

        @if ($transaksiList->isEmpty())
          <div class="p-10 text-center space-y-3">
            <div class="w-12 h-12 mx-auto rounded-2xl bg-[#E6F4F1] text-[#04786B] flex items-center justify-center">
              <i data-lucide="shopping-bag" class="w-6 h-6"></i>
            </div>
            <h2 class="text-sm font-bold text-slate-900">Belum ada riwayat pesanan</h2>
            <p class="text-xs text-slate-500 max-w-sm mx-auto">
              Anda belum melakukan pemesanan. Jelajahi katalog produk inovasi dan layanan laboratorium PNJ.
            </p>
            <a href="{{ url('/katalog') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#04786B] text-white text-xs font-bold hover:bg-[#036257] transition">
              Jelajahi Katalog
            </a>
          </div>
        @else
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                  <th class="py-3.5 px-5">ID Pesanan &amp; Deskripsi</th>
                  <th class="py-3.5 px-4">Tanggal</th>
                  <th class="py-3.5 px-4">Total Harga</th>
                  <th class="py-3.5 px-4">Status</th>
                  <th class="py-3.5 px-5 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 text-xs">
                @foreach ($transaksiList as $trx)
                  @php
                    $firstItem  = $trx->items->first();
                    $extraCount = max(0, $trx->items->count() - 1);
                    $judulUtama = $firstItem ? $firstItem->judul_saat_transaksi : 'Pesanan PNJ Prime';
                    $hasBukti   = ! empty($trx->url_bukti_pembayaran);
                    $statusBadge = match (true) {
                      $trx->status_pembayaran === 'lunas'                           => ['bg-emerald-50 text-emerald-700', 'bg-emerald-500', 'Lunas'],
                      $trx->status_pembayaran === 'menunggu_pembayaran' && $hasBukti => ['bg-[#E6F4F1] text-[#04786B]', 'bg-[#04786B]', 'Menunggu Verifikasi RTPU'],
                      $trx->status_pembayaran === 'menunggu_pembayaran'             => ['bg-amber-50 text-amber-700', 'bg-amber-500', 'Menunggu Pembayaran'],
                      $trx->status_pembayaran === 'gagal'                           => ['bg-rose-50 text-rose-700', 'bg-rose-500', 'Gagal'],
                      default                                                       => ['bg-slate-100 text-slate-600', 'bg-slate-400', ucfirst(str_replace('_', ' ', $trx->status_pembayaran))],
                    };
                    $rekBank = $trx->rekeningBlu?->nama_bank ?? 'Bank Mandiri';
                    $rekNo   = $trx->rekeningBlu?->nomor_rekening ?? '1234567890';
                    $rekNama = $trx->rekeningBlu?->nama_rekening ?? 'Rekening Penerimaan BPO PNJ BLU';
                  @endphp
                  <tr class="hover:bg-[#FCF9F6] transition">
                    <td class="py-4 px-5">
                      <a href="{{ route('pesanan.show', $trx->id) }}" class="text-[11px] font-mono font-bold text-[#04786B] hover:underline">
                        #{{ $trx->nomor_order }}
                      </a>
                      <a href="{{ route('pesanan.show', $trx->id) }}" class="block font-bold text-slate-900 mt-0.5 hover:text-[#04786B]">
                        {{ $judulUtama }}
                        @if ($extraCount > 0)
                          <span class="text-[11px] font-normal text-slate-500">(+{{ $extraCount }} item lainnya)</span>
                        @endif
                      </a>
                      @if ($hasBukti)
                        <a href="{{ asset('storage/' . $trx->url_bukti_pembayaran) }}" target="_blank"
                           class="inline-flex items-center gap-1 text-[10px] font-semibold text-[#04786B] hover:underline mt-1">
                          <i data-lucide="file-check-2" class="w-3 h-3"></i>
                          Lihat bukti transfer
                        </a>
                      @endif
                    </td>
                    <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                      {{ $trx->created_at?->translatedFormat('d M Y') ?? '-' }}
                    </td>
                    <td class="py-4 px-4 font-extrabold text-slate-900 whitespace-nowrap">
                      {{ $fmt($trx->total_harga) }}
                    </td>
                    <td class="py-4 px-4 whitespace-nowrap">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $statusBadge[0] }} text-[11px] font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full {{ $statusBadge[1] }}"></span>
                        {{ $statusBadge[2] }}
                      </span>
                    </td>
                    <td class="py-4 px-5 text-right whitespace-nowrap">
                      <div class="inline-flex items-center justify-end gap-1.5">
                        <a href="{{ route('pesanan.show', $trx->id) }}"
                           class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-[#FAF4EE] hover:bg-[#F2E4D7] border border-[#E7D4C5] text-slate-700 text-[11px] font-semibold transition">
                          <i data-lucide="eye" class="w-3 h-3"></i>
                          <span>Detail</span>
                        </a>
                        @if ($trx->status_pembayaran === 'menunggu_pembayaran')
                          <button type="button"
                                  onclick="openUploadModal('{{ route('pesanan.bukti', $trx->id) }}', '{{ $trx->nomor_order }}', '{{ $fmt($trx->total_harga) }}', '{{ $rekBank }}', '{{ $rekNo }}', '{{ $rekNama }}')"
                                  class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#04786B] hover:bg-[#036257] text-white text-[11px] font-semibold transition">
                            <i data-lucide="upload" class="w-3 h-3"></i>
                            <span>{{ $hasBukti ? 'Ganti Bukti' : 'Unggah Bukti Bayar' }}</span>
                          </button>
                        @endif
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </section>

    </div>
  </div>
</div>

<!-- MODAL UNGGAH BUKTI BAYAR -->
<div id="uploadBuktiModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-md w-full p-6 border border-[#F0E2D6] shadow-2xl space-y-4">
    <div class="flex items-start justify-between gap-3">
      <div>
        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#04786B]">Pembayaran BLU PNJ</span>
        <h3 class="text-lg font-extrabold text-slate-900 mt-0.5">Unggah Bukti Transfer</h3>
        <p id="modalOrderInfo" class="text-xs text-slate-500 mt-0.5"></p>
      </div>
      <button type="button" onclick="closeUploadModal()" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </div>

    <div class="rounded-2xl bg-[#FAF6F2] border border-[#EFE0D3] p-3.5 text-xs space-y-1">
      <div class="flex justify-between">
        <span class="text-slate-500">Rekening Tujuan</span>
        <span id="modalRekBank" class="font-bold text-slate-800"></span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500">No. Rekening</span>
        <span id="modalRekNo" class="font-mono font-extrabold text-slate-900"></span>
      </div>
      <div class="flex justify-between">
        <span class="text-slate-500">Atas Nama</span>
        <span id="modalRekNama" class="font-semibold text-slate-700 text-right"></span>
      </div>
      <div class="pt-2 mt-1 border-t border-[#EFE0D3] flex justify-between items-center">
        <span class="text-slate-600 font-semibold">Total Transfer</span>
        <span id="modalTotal" class="text-sm font-extrabold text-[#04786B]"></span>
      </div>
    </div>

    <form id="uploadBuktiForm" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf
      <label class="cursor-pointer rounded-2xl border border-dashed border-[#DFC7B6] bg-[#FDF8F3] hover:bg-[#FAF0E6] p-5 flex flex-col items-center justify-center text-center transition">
        <div class="w-10 h-10 rounded-full bg-[#E6F4F1] text-[#04786B] flex items-center justify-center mb-2">
          <i data-lucide="upload-cloud" class="w-5 h-5"></i>
        </div>
        <span class="text-xs font-semibold text-slate-800">Klik untuk memilih file bukti transfer</span>
        <span id="modalFileLabel" class="text-[10px] text-slate-400 mt-1">JPG, JPEG, PNG, atau PDF (Maks. 5MB)</span>
        <input type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf" required class="hidden"
               onchange="document.getElementById('modalFileLabel').textContent = this.files[0]?.name || 'Pilih file'" />
      </label>

      <div class="flex items-center gap-2">
        <button type="button" onclick="closeUploadModal()"
                class="flex-1 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
          Batal
        </button>
        <button type="submit"
                class="flex-1 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-bold transition">
          Kirim Bukti Bayar
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openUploadModal(actionUrl, orderNo, total, bank, norek, atasNama) {
    document.getElementById('uploadBuktiForm').action = actionUrl;
    document.getElementById('modalOrderInfo').textContent = 'Pesanan #' + orderNo;
    document.getElementById('modalTotal').textContent = total;
    document.getElementById('modalRekBank').textContent = bank;
    document.getElementById('modalRekNo').textContent = norek;
    document.getElementById('modalRekNama').textContent = atasNama;
    document.getElementById('modalFileLabel').textContent = 'JPG, JPEG, PNG, atau PDF (Maks. 5MB)';
    document.getElementById('uploadBuktiModal').classList.remove('hidden');
  }

  function closeUploadModal() {
    document.getElementById('uploadBuktiModal').classList.add('hidden');
  }
</script>
@endpush
