@extends('layouts.rtpu', ['activeMenu' => 'roles', 'breadcrumb' => 'Pengaturan Hak Akses'])

@section('title', 'Pengaturan Hak Akses (Role & Permissions) - Super Admin PNJ Prime')

@section('content')
<div class="flex flex-wrap items-start justify-between gap-4">
  <div>
    <span class="px-2.5 py-1 rounded-lg bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">SK Rektor / Direktur BLU No. 18/PNJ/2024</span>
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">Pengaturan Akses Halaman (Role &amp; Permissions)</h1>
    <p class="text-xs text-slate-600 mt-1">Kelola otorisasi granular dan hak akses halaman secara langsung bagi P3M, Pimpinan, dan Admin RTPU.</p>
  </div>
  <span class="px-3 py-1 rounded-full bg-[#E6F4F1] text-[#04786B] text-[10px] font-extrabold">&#10003; Penegakan Middleware Aktif</span>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6]"><div class="text-[10px] font-extrabold uppercase text-slate-400">Peran Terkelola</div><div class="text-2xl font-extrabold mt-2">3 Role Inti</div><div class="text-[11px] text-slate-500 mt-1">P3M, Pimpinan, Admin RTPU</div></div>
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6]"><div class="text-[10px] font-extrabold uppercase text-slate-400">Modul Terkelola</div><div class="text-2xl font-extrabold mt-2">6 Modul Utama</div><div class="text-[11px] text-slate-500 mt-1">Hilirisasi &amp; BLU Terintegrasi</div></div>
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6]"><div class="text-[10px] font-extrabold uppercase text-slate-400">Kebijakan Keamanan</div><div class="text-2xl font-extrabold mt-2">Real-Time Guard</div><div class="text-[11px] text-slate-500 mt-1">Berlaku langsung pada route</div></div>
  <div class="bg-white rounded-2xl p-5 border border-[#F0E2D6]"><div class="text-[10px] font-extrabold uppercase text-slate-400">Audit Trail</div><div class="text-2xl font-extrabold mt-2">Tercatat Otomatis</div><div class="text-[11px] text-slate-500 mt-1">Disimpan ke Audit Log sistem</div></div>
</div>

@php
  $modules = [
    ['key' => 'pengajuan', 'nama' => 'Modul Pengajuan Inovasi',   'tag' => 'Portal Peneliti',      'desc' => 'Pengisian proposal, unggah berkas prototipe TRL, formulir pengajuan inovasi (/inovasi/*, /p3m/ajukan).'],
    ['key' => 'kurasi',    'nama' => 'Dasbor Kurasi & Evaluasi',  'tag' => 'Kurasi & Validasi',    'desc' => 'Penilaian kelayakan, revisi, dan persetujuan inovasi oleh kurator (/kurasi/*).'],
    ['key' => 'hpp',       'nama' => 'Dasbor Penetapan HPP',      'tag' => 'Finansial & Tarif',    'desc' => 'Perhitungan tarif resmi layanan BLU dan penetapan harga jual (/harga/*).'],
    ['key' => 'kyc',       'nama' => 'Verifikasi KYC Eksternal',  'tag' => 'Tata Kelola Pengguna', 'desc' => 'Validasi dokumen KTP, NPWP, NIB, dan aktivasi akun mitra (/rtpu/kyc, /rtpu/verifikasi/*).'],
    ['key' => 'etalase',   'nama' => 'Manajemen Etalase & Order', 'tag' => 'Komersialisasi Riset', 'desc' => 'Publikasi etalase, konfirmasi pembayaran order BLU, & jadwal lab (/rtpu/publikasi, /rtpu/pesanan).'],
    ['key' => 'laporan',   'nama' => 'Laporan Transaksi BLU',     'tag' => 'Akuntansi & Audit',    'desc' => 'Rekapitulasi omzet komersial, analitik, dan ekspor CSV laporan (/laporan/*).'],
  ];
@endphp

<form action="{{ route('rtpu.roles.simpan') }}" method="POST" class="space-y-5">
  @csrf

  <section class="bg-white rounded-3xl border border-[#F0E2D6] overflow-hidden shadow-2xs">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-[#FCF3EB] border-b border-[#EFE0D3] text-[10px] font-extrabold uppercase">
            <th class="py-4 px-6 text-[#04786B]">Modul &amp; Halaman Sistem (6 Modul)</th>
            <th class="py-4 px-4 text-center">P3M / Admin Jurusan</th>
            <th class="py-4 px-4 text-center">Pimpinan</th>
            <th class="py-4 px-6 text-center bg-[#F3E7DA]">Admin RTPU <span class="px-1.5 py-0.5 rounded bg-[#04786B] text-white text-[8px]">Super Admin</span></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach ($modules as $m)
            @php $key = $m['key']; @endphp
            <tr>
              <td class="py-4 px-6 max-w-md">
                <div class="font-extrabold text-slate-900 text-sm">
                  {{ $m['nama'] }}
                  <span class="px-2 py-0.5 rounded bg-[#FCF3EB] text-[9px]">{{ $m['tag'] }}</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-1">{{ $m['desc'] }}</p>
              </td>
              @foreach (['p3m', 'pimp', 'rtpu'] as $col)
                @php $isActive = ! empty($permissions[$key][$col]); @endphp
                <td class="py-4 px-4 text-center {{ $col === 'rtpu' ? 'bg-[#F9EFE6]/60' : '' }}">
                  <input type="hidden" name="permissions[{{ $key }}][{{ $col }}]" value="{{ $isActive ? '1' : '0' }}" class="perm-input">
                  <button type="button" onclick="togglePerm(this)" data-active="{{ $isActive ? '1' : '0' }}" class="inline-flex flex-col items-center gap-1">
                    <span class="w-11 h-6 rounded-full p-0.5 transition flex items-center {{ $isActive ? 'bg-[#04786B] justify-end' : 'bg-[#EAD9CA] justify-start' }}">
                      <span class="w-5 h-5 rounded-full bg-white shadow-2xs"></span>
                    </span>
                    <span class="perm-label text-[9px] font-extrabold {{ $isActive ? 'text-[#04786B]' : 'text-slate-400' }}">
                      {{ $isActive ? 'Aktif' : 'Non-aktif' }}
                    </span>
                  </button>
                </td>
              @endforeach
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <div class="bg-white rounded-2xl p-4 border border-[#F0E2D6] flex flex-wrap items-center justify-between gap-4">
    <span class="text-xs text-slate-600">Setiap perubahan langsung berlaku dan dicatat dalam <strong>Audit Log Sistem</strong>.</span>
    <div class="flex gap-2.5 text-xs">
      <button type="button" onclick="window.location.reload()" class="px-4 py-2.5 rounded-xl bg-[#FCF6F0] border border-[#E7D4C5] font-bold hover:bg-[#F3E6DA] transition">
        Batalkan Perubahan
      </button>
      <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#04786B] hover:bg-[#036257] text-white font-extrabold shadow-xs transition">
        Simpan Perubahan Akses
      </button>
    </div>
  </div>
</form>
@endsection

@push('scripts')
<script>
  function togglePerm(btn) {
    const next = btn.dataset.active !== '1';
    btn.dataset.active = next ? '1' : '0';
    btn.closest('td').querySelector('.perm-input').value = next ? '1' : '0';

    const track = btn.querySelector('span');
    const label = btn.querySelector('.perm-label');
    track.className = 'w-11 h-6 rounded-full p-0.5 transition flex items-center ' + (next ? 'bg-[#04786B] justify-end' : 'bg-[#EAD9CA] justify-start');
    label.className = 'perm-label text-[9px] font-extrabold ' + (next ? 'text-[#04786B]' : 'text-slate-400');
    label.textContent = next ? 'Aktif' : 'Non-aktif';
  }
</script>
@endpush
