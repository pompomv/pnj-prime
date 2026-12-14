@extends('layouts.p3m', ['activeMenu' => 'pengajuan', 'breadcrumb' => 'Ajukan Inovasi Baru'])

@section('title', 'Pengajuan Inovasi Baru Jurusan - P3M PNJ Prime')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pengajuan Inovasi Baru Jurusan</h1>
    <p class="text-xs text-slate-600 mt-1">Daftarkan produk inovasi riset terapan atau layanan uji laboratorium ke PostgreSQL PNJ Prime untuk kurasi dan hilirisasi.</p>
  </div>
  <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-xl bg-white border border-[#E7D4C5] text-xs font-bold text-slate-700 hover:text-[#04786B]">
    &larr; Kembali ke Dasbor P3M
  </a>
</div>

@if ($errors->any())
  <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
    @foreach ($errors->all() as $error)
      <p>&bull; {{ $error }}</p>
    @endforeach
  </div>
@endif

<form action="{{ route('inovasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-5xl">
  @csrf

  <!-- 1. Data Dasar -->
  <div class="bg-white rounded-3xl p-6 sm:p-7 border border-[#F0E2D6] space-y-4 text-xs">
    <h2 class="text-base font-extrabold text-slate-900">1. Data Dasar Inovasi &amp; Kategori</h2>

    <div>
      <label for="pengaju_id" class="block font-extrabold mb-1">Pemilik / Pengaju Inovasi (Dosen atau Mahasiswa PNJ) <span class="text-rose-500">*</span></label>
      <select id="pengaju_id" name="pengaju_id" required
              class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] font-bold focus:outline-none focus:border-[#04786B]">
        <option value="">-- Pilih Dosen / Mahasiswa Pemilik Inovasi --</option>
        @foreach ($pengajuList ?? [] as $p)
          <option value="{{ $p->id }}" {{ old('pengaju_id') == $p->id ? 'selected' : '' }}>
            [{{ strtoupper($p->role) }}] {{ $p->name }}{{ $p->nim_nip ? ' (' . $p->nim_nip . ')' : '' }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div class="sm:col-span-2">
        <label for="judul" class="block font-extrabold mb-1">Judul Inovasi / Nama Layanan <span class="text-rose-500">*</span></label>
        <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required
               placeholder="Contoh: Sistem IoT Monitoring Getaran Mesin CNC"
               class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] font-semibold focus:outline-none focus:border-[#04786B]" />
      </div>
      <div>
        <label for="tipe_item" class="block font-extrabold mb-1">Tipe Item <span class="text-rose-500">*</span></label>
        <select id="tipe_item" name="tipe_item" required onchange="toggleTipeFields(this.value)"
                class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] font-bold focus:outline-none focus:border-[#04786B]">
          <option value="produk_fisik" {{ old('tipe_item', 'produk_fisik') === 'produk_fisik' ? 'selected' : '' }}>Produk Fisik / Alat Riset</option>
          <option value="jasa" {{ old('tipe_item') === 'jasa' ? 'selected' : '' }}>Layanan Jasa / Pengujian Lab</option>
        </select>
      </div>
    </div>

    <div>
      <label for="deskripsi" class="block font-extrabold mb-1">Deskripsi Lengkap &amp; Spesifikasi Teknis <span class="text-rose-500">*</span></label>
      <textarea id="deskripsi" name="deskripsi" rows="4" required
                placeholder="Jelaskan spesifikasi teknis, keunggulan riset, dan standar pengujian..."
                class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] focus:outline-none focus:border-[#04786B]">{{ old('deskripsi') }}</textarea>
    </div>
  </div>

  <!-- 2. HPP & Ketersediaan -->
  <div class="bg-white rounded-3xl p-6 sm:p-7 border border-[#F0E2D6] space-y-4 text-xs">
    <h2 class="text-base font-extrabold text-slate-900">2. Estimasi HPP &amp; Skema Ketersediaan</h2>

    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
      <div>
        <label for="hpp" class="block font-extrabold mb-1">HPP Usulan (Rp) <span class="text-rose-500">*</span></label>
        <input type="number" id="hpp" name="hpp" min="0" value="{{ old('hpp') }}" required placeholder="5000000"
               class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] font-bold focus:outline-none focus:border-[#04786B]" />
      </div>
      <div>
        <label for="satuan" class="block font-extrabold mb-1">Satuan <span class="text-rose-500">*</span></label>
        <input type="text" id="satuan" name="satuan" value="{{ old('satuan', 'Unit') }}" required placeholder="Unit / Sesi / Sampel"
               class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] font-semibold focus:outline-none focus:border-[#04786B]" />
      </div>
      <div id="stokField">
        <label for="stok" class="block font-extrabold mb-1">Stok Awal</label>
        <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', 1) }}"
               class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] font-bold focus:outline-none focus:border-[#04786B]" />
      </div>
      <div id="ketersediaanField">
        <label for="status_ketersediaan" class="block font-extrabold mb-1">Ketersediaan</label>
        <select id="status_ketersediaan" name="status_ketersediaan"
                class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] font-bold focus:outline-none focus:border-[#04786B]">
          <option value="tersedia" {{ old('status_ketersediaan', 'tersedia') === 'tersedia' ? 'selected' : '' }}>Ready Stock</option>
          <option value="pre_order" {{ old('status_ketersediaan') === 'pre_order' ? 'selected' : '' }}>Pre-Order (PO)</option>
        </select>
      </div>
    </div>

    <div>
      <label for="estimasi_preorder" class="block font-extrabold mb-1">Estimasi Pre-Order / Pengerjaan (opsional)</label>
      <input type="text" id="estimasi_preorder" name="estimasi_preorder" value="{{ old('estimasi_preorder') }}"
             placeholder="Contoh: 14 hari kerja"
             class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] focus:outline-none focus:border-[#04786B]" />
    </div>
  </div>

  <!-- 3. Media & Dokumen -->
  <div class="bg-white rounded-3xl p-6 sm:p-7 border border-[#F0E2D6] space-y-4 text-xs">
    <h2 class="text-base font-extrabold text-slate-900">3. Media Visual &amp; Dokumen Kurasi</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label for="foto_prototipe" class="block font-extrabold mb-1">Foto Produk / Prototipe (Maks. 4MB)</label>
        <input type="file" id="foto_prototipe" name="foto_prototipe" accept="image/*"
               class="w-full text-[11px] text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#E6F4F1] file:text-[#04786B] file:font-bold" />
      </div>
      <div>
        <label for="dokumen_kurasi" class="block font-extrabold mb-1">Dokumen Pendukung / HKI (PDF/DOC, Maks. 10MB)</label>
        <input type="file" id="dokumen_kurasi" name="dokumen_kurasi" accept=".pdf,.doc,.docx"
               class="w-full text-[11px] text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#E6F4F1] file:text-[#04786B] file:font-bold" />
      </div>
    </div>

    <div>
      <label for="url_video_youtube" class="block font-extrabold mb-1">URL Video Demo YouTube (opsional)</label>
      <input type="url" id="url_video_youtube" name="url_video_youtube" value="{{ old('url_video_youtube') }}"
             placeholder="https://www.youtube.com/watch?v=..."
             class="w-full px-4 py-2.5 rounded-xl bg-[#FCF9F6] border border-[#E7D4C5] focus:outline-none focus:border-[#04786B]" />
    </div>
  </div>

  <div class="flex items-center justify-end gap-3">
    <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl bg-white border border-[#E7D4C5] text-xs font-bold text-slate-700">Batal</a>
    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white text-xs font-extrabold shadow-xs transition">
      Kirim Usulan Inovasi
    </button>
  </div>
</form>
@endsection

@push('scripts')
<script>
  function toggleTipeFields(tipe) {
    const isJasa = tipe === 'jasa';
    document.getElementById('stokField').classList.toggle('hidden', isJasa);
    document.getElementById('ketersediaanField').classList.toggle('hidden', isJasa);
  }
  toggleTipeFields(document.getElementById('tipe_item').value);
</script>
@endpush
